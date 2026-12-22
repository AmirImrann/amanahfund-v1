<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organization;
use App\Models\Tabung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    /**
     * Display, search and filter registered organizations.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $status = $request->query('status', '');

        // Only accept the supported status filters.
        if (!in_array($status, ['', 'Active', 'Inactive'], true)) {
            $status = '';
        }

        $organizations = Organization::with(['user', 'tabung'])

            // Search organization information.
            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    $q->where('organization_name', 'like', "%{$search}%")
                      ->orWhere('registration_no', 'like', "%{$search}%")
                      ->orWhere('organization_type', 'like', "%{$search}%")
                      ->orWhere('contact_no', 'like', "%{$search}%")

                      // Search organization email.
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('email', 'like', "%{$search}%");
                      });

                });

            })

            // Filter by account status.
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })

            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('administrator.organizations.index', compact(
            'organizations',
            'search',
            'status'
        ));
    }


    /**
     * Display the organization registration form.
     */
    public function create()
    {
        return view('administrator.organizations.create');
    }


    /**
     * Register an organization and automatically create its tabung.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'organization_name' => [
                'required',
                'string',
                'max:255'
            ],

            'registration_no' => [
                'nullable',
                'string',
                'max:255',
                'unique:organizations,registration_no'
            ],

            'organization_type' => [
                'nullable',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'confirmed',
                'min:8'
            ],

            'contact_no' => [
                'nullable',
                'string',
                'max:30'
            ],

            'address' => [
                'nullable',
                'string'
            ],

            'description' => [
                'nullable',
                'string'
            ],

        ]);

        DB::transaction(function () use ($validated) {

            // Create organization login account.
            $user = User::create([

                'name' => $validated['organization_name'],

                'email' => $validated['email'],

                'password' => Hash::make($validated['password']),

                'role' => 'Organization',

                'phone' => $validated['contact_no'] ?? null,

                'address' => $validated['address'] ?? null,

                'status_acc' => true,

            ]);

            // Create organization profile.
            $organization = Organization::create([

                'user_id' => $user->user_id,

                'organization_name' => $validated['organization_name'],

                'registration_no' => $validated['registration_no'] ?? null,

                'organization_type' => $validated['organization_type'] ?? null,

                'address' => $validated['address'] ?? null,

                'contact_no' => $validated['contact_no'] ?? null,

                'description' => $validated['description'] ?? null,

                'status' => 'Active',

            ]);

            // Automatically create one dedicated tabung.
            Tabung::create([

                'organization_id' => $organization->organization_id,

                'total_donation' => 0,

                'total_allocated' => 0,

                'available_balance' => 0,

            ]);

        });

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organization registered and tabung created successfully.');
    }


    /**
     * Display organization details.
     */
    public function show(Organization $organization)
    {
        $organization->load([
            'user',
            'tabung',
            'fundRequests'
        ]);

        return view(
            'administrator.organizations.show',
            compact('organization')
        );
    }


    /**
     * Display the organization edit form.
     */
    public function edit(Organization $organization)
    {
        $organization->load('user');

        return view(
            'administrator.organizations.edit',
            compact('organization')
        );
    }


    /**
     * Update organization information and login email.
     */
    public function update(Request $request, Organization $organization)
    {
        $organization->load('user');

        $validated = $request->validate([

            'organization_name' => [
                'required',
                'string',
                'max:255'
            ],

            'registration_no' => [
                'nullable',
                'string',
                'max:255',

                Rule::unique('organizations', 'registration_no')
                    ->ignore($organization->organization_id, 'organization_id'),
            ],

            'organization_type' => [
                'nullable',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',

                Rule::unique('users', 'email')
                    ->ignore($organization->user_id, 'user_id'),
            ],

            'contact_no' => [
                'nullable',
                'string',
                'max:30'
            ],

            'address' => [
                'nullable',
                'string'
            ],

            'description' => [
                'nullable',
                'string'
            ],

        ]);

        DB::transaction(function () use ($validated, $organization) {

            // Update organization profile.
            $organization->update([

                'organization_name' => $validated['organization_name'],

                'registration_no' => $validated['registration_no'] ?? null,

                'organization_type' => $validated['organization_type'] ?? null,

                'contact_no' => $validated['contact_no'] ?? null,

                'address' => $validated['address'] ?? null,

                'description' => $validated['description'] ?? null,

            ]);

            // Update the linked login account.
            $organization->user->update([

                'name' => $validated['organization_name'],

                'email' => $validated['email'],

                'phone' => $validated['contact_no'] ?? null,

                'address' => $validated['address'] ?? null,

            ]);

        });

        return redirect()
            ->route('admin.organizations.show', $organization)
            ->with('success', 'Organization information updated successfully.');
    }


    /**
     * Activate or deactivate an organization account.
     */
    
public function toggleStatus(Organization $organization)
{
    $newStatus = $organization->status === 'Active'
        ? 'Inactive'
        : 'Active';

    DB::transaction(function () use ($organization, $newStatus) {

        $organization->update([
            'status' => $newStatus,
        ]);

        $organization->user->update([
            'status_acc' => $newStatus === 'Active',
        ]);

        // Revoke all existing mobile API tokens when deactivated.
        if ($newStatus === 'Inactive') {
            $organization->user->tokens()->delete();
        }
    });

    return redirect()
        ->route('admin.organizations.show', $organization)
        ->with(
            'success',
            'Organization account is now ' . strtolower($newStatus) . '.'
        );
}

    }


