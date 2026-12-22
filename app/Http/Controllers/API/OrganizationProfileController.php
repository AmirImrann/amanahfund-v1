<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrganizationProfileController extends Controller
{
    /**
     * Retrieve the authenticated organization's profile.
     */
    public function show(Request $request)
    {
        $organization = Organization::with('user')
            ->where('user_id', $request->user()->user_id)
            ->firstOrFail();

        return response()->json([
            'message' => 'Organization profile retrieved successfully.',
            'organization' => $organization,
        ]);
    }

    /**
     * Update the authenticated organization's profile.
     */
    public function update(Request $request)
    {
        $organization = Organization::where(
            'user_id',
            $request->user()->user_id
        )->firstOrFail();

        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_type' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'contact_no' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],

            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        $organization->update([
            'organization_name' => $validated['organization_name'],
            'organization_type' => $validated['organization_type'] ?? null,
            'description' => $validated['description'] ?? null,
            'contact_no' => $validated['contact_no'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        if ($request->hasFile('profile_image')) {
            if ($organization->profile_image) {
                Storage::disk('public')->delete(
                    $organization->profile_image
                );
            }

            $organization->profile_image = $request
                ->file('profile_image')
                ->store('organizations/profiles', 'public');
        }

        if ($request->hasFile('cover_image')) {
            if ($organization->cover_image) {
                Storage::disk('public')->delete(
                    $organization->cover_image
                );
            }

            $organization->cover_image = $request
                ->file('cover_image')
                ->store('organizations/covers', 'public');
        }

        $organization->save();

        return response()->json([
            'message' => 'Organization profile updated successfully.',
            'organization' => $organization->fresh('user'),
        ]);
    }
}
