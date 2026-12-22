<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Tabung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrganizationTabungController extends Controller
{
    private function getOrganization(Request $request): ?Organization
    {
        $user = $request->user();

        if (!$user || $user->role !== 'Organization') {
            return null;
        }

        return Organization::where(
            'user_id',
            $user->user_id
        )->first();
    }

    /**
     * List all Tabungs belonging to the authenticated organisation.
     */
    public function index(Request $request)
    {
        $organization = $this->getOrganization($request);

        if (!$organization) {
            return response()->json([
                'message' => 'Organization account not found or unauthorized.',
            ], 403);
        }

        $tabungs = Tabung::where(
            'organization_id',
            $organization->organization_id
        )
            ->orderByDesc('tabung_id')
            ->get();

        return response()->json([
            'message' => 'Tabungs retrieved successfully.',
            'data' => $tabungs,
        ]);
    }

    /**
     * Create a new Tabung.
     */
    public function store(Request $request)
    {
        $organization = $this->getOrganization($request);

        if (!$organization || $organization->status !== 'Active') {
            return response()->json([
                'message' => 'An active organization account is required.',
            ], 403);
        }

        $validated = $request->validate([
            'tabung_name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'target_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
            ],
        ]);

        $tabung = Tabung::create([
            'organization_id' => $organization->organization_id,
            'tabung_name' => $validated['tabung_name'],
            'description' => $validated['description'] ?? null,
            'target_amount' => $validated['target_amount'] ?? null,
            'total_donation' => 0,
            'total_allocated' => 0,
            'available_balance' => 0,
            'status' => 'Active',
        ]);

        return response()->json([
            'message' => 'Tabung created successfully.',
            'data' => $tabung,
        ], 201);
    }

    /**
     * Update an organisation's own active Tabung.
     */
    public function update(Request $request, $tabungId)
    {
        $organization = $this->getOrganization($request);

        if (!$organization || $organization->status !== 'Active') {
            return response()->json([
                'message' => 'An active organization account is required.',
            ], 403);
        }

        $validated = $request->validate([
            'tabung_name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'target_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
            ],
        ]);

        $tabung = Tabung::where(
            'tabung_id',
            $tabungId
        )
            ->where(
                'organization_id',
                $organization->organization_id
            )
            ->first();

        if (!$tabung) {
            return response()->json([
                'message' => 'Tabung not found.',
            ], 404);
        }

        if ($tabung->status !== 'Active') {
            return response()->json([
                'message' => 'Closed Tabungs cannot be edited.',
            ], 422);
        }

        $tabung->update([
            'tabung_name' => $validated['tabung_name'],
            'description' => $validated['description'] ?? null,
            'target_amount' => $validated['target_amount'] ?? null,
        ]);

        return response()->json([
            'message' => 'Tabung updated successfully.',
            'data' => $tabung->fresh(),
        ]);
    }

    /**
     * Close an organisation's own Tabung.
     * Financial records and balances are retained.
     */
    public function close(Request $request, $tabungId)
    {
        $organization = $this->getOrganization($request);

        if (!$organization || $organization->status !== 'Active') {
            return response()->json([
                'message' => 'An active organization account is required.',
            ], 403);
        }

        $tabung = Tabung::where(
            'tabung_id',
            $tabungId
        )
            ->where(
                'organization_id',
                $organization->organization_id
            )
            ->lockForUpdate()
            ->first();

        if (!$tabung) {
            return response()->json([
                'message' => 'Tabung not found.',
            ], 404);
        }

        if ($tabung->status === 'Closed') {
            return response()->json([
                'message' => 'This Tabung is already closed.',
            ], 422);
        }

        DB::transaction(function () use ($tabung, $request) {
            $lockedTabung = Tabung::where(
                'tabung_id',
                $tabung->tabung_id
            )->lockForUpdate()->firstOrFail();

            $lockedTabung->update([
                'status' => 'Closed',
                'closed_at' => now(),
                'closed_by' => $request->user()->user_id,
            ]);
        });

        return response()->json([
            'message' => 'Tabung closed successfully. Its financial history and balances have been retained.',
            'data' => $tabung->fresh(),
        ]);
    }
}
