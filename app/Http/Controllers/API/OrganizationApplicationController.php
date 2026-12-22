<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationApplication;
use App\Models\OrganizationApplicationHistory;
use App\Models\User;
use App\Services\OrganizationApplicationMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OrganizationApplicationController extends Controller
{
    public function store(
        Request $request,
        OrganizationApplicationMailer $mailer
    ) {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'],
            'organization_name' => ['required', 'string', 'max:255'],
            'registration_no' => ['required', 'string', 'max:255'],
            'organization_type' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'contact_no' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string'],

            'registration_document' => [
                'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240',
            ],

            'supporting_document' => [
                'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240',
            ],
        ]);

        $email = strtolower(trim($validated['email']));
        $registrationNo = trim($validated['registration_no']);

        if (
            Organization::where('registration_no', $registrationNo)->exists() ||
            User::where('email', $email)->exists()
        ) {
            throw ValidationException::withMessages([
                'email' => 'This email or organization registration number is already registered.',
            ]);
        }

        $application = OrganizationApplication::where('email', $email)->first();

        if ($application && $application->status !== 'Rejected') {
            throw ValidationException::withMessages([
                'email' => 'An application with this email already exists. Current status: '
                    . $application->status . '.',
            ]);
        }

        $registrationQuery = OrganizationApplication::where(
            'registration_no',
            $registrationNo
        );

        if ($application) {
            $registrationQuery->where(
                'application_id',
                '!=',
                $application->application_id
            );
        }

        if ($registrationQuery->exists()) {
            throw ValidationException::withMessages([
                'registration_no' => 'This registration number is already used in another application.',
            ]);
        }

        if (!$application && empty($validated['password'])) {
            throw ValidationException::withMessages([
                'password' => 'A password is required for a new application.',
            ]);
        }

        if (
            !$request->hasFile('registration_document') &&
            (!$application || !$application->registration_document_path)
        ) {
            throw ValidationException::withMessages([
                'registration_document' => 'Please upload your organization registration document.',
            ]);
        }

        $oldRegistrationPath = $application?->registration_document_path;
        $oldSupportingPath = $application?->supporting_document_path;

        $registrationPath = $oldRegistrationPath;
        $supportingPath = $oldSupportingPath;

        if ($request->hasFile('registration_document')) {
            $registrationPath = $request->file('registration_document')
                ->store('organization-applications', 'local');
        }

        if ($request->hasFile('supporting_document')) {
            $supportingPath = $request->file('supporting_document')
                ->store('organization-applications', 'local');
        }

        try {
            $application = DB::transaction(function () use (
                $validated,
                $email,
                $registrationNo,
                $application,
                $registrationPath,
                $supportingPath
            ) {
                $isResubmission = $application !== null;
                $previousStatus = $application?->status;

                $data = [
                    'applicant_name' => $validated['applicant_name'],
                    'email' => $email,
                    'organization_name' => $validated['organization_name'],
                    'registration_no' => $registrationNo,
                    'organization_type' => $validated['organization_type'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'contact_no' => $validated['contact_no'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'registration_document_path' => $registrationPath,
                    'supporting_document_path' => $supportingPath,
                    'status' => $isResubmission ? 'Resubmitted' : 'Pending',
                    'rejection_reason' => null,
                    'admin_feedback' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'submitted_at' => now(),
                    'resubmission_count' => $isResubmission
                        ? $application->resubmission_count + 1
                        : 0,
                ];

                if (!empty($validated['password'])) {
                    $data['password'] = Hash::make($validated['password']);
                }

                if ($isResubmission) {
                    $application->update($data);
                } else {
                    $application = OrganizationApplication::create($data);
                }

                OrganizationApplicationHistory::create([
                    'application_id' => $application->application_id,
                    'action' => $isResubmission ? 'Resubmitted' : 'Submitted',
                    'previous_status' => $previousStatus,
                    'new_status' => $application->status,
                    'remarks' => $isResubmission
                        ? 'Organization submitted a revised application.'
                        : 'Organization submitted a new application.',
                    'performed_by' => null,
                    'metadata' => [
                        'resubmission_count' => $application->resubmission_count,
                    ],
                ]);

                return $application;
            });
        } catch (\Throwable $exception) {
            if (
                $registrationPath &&
                $registrationPath !== $oldRegistrationPath
            ) {
                Storage::disk('local')->delete($registrationPath);
            }

            if (
                $supportingPath &&
                $supportingPath !== $oldSupportingPath
            ) {
                Storage::disk('local')->delete($supportingPath);
            }

            throw $exception;
        }

        if (
            $oldRegistrationPath &&
            $oldRegistrationPath !== $registrationPath
        ) {
            Storage::disk('local')->delete($oldRegistrationPath);
        }

        if (
            $oldSupportingPath &&
            $oldSupportingPath !== $supportingPath
        ) {
            Storage::disk('local')->delete($oldSupportingPath);
        }

        $application->refresh();

        if ($application->status === 'Resubmitted') {
            $mailer->resubmitted($application);
        } else {
            $mailer->submitted($application);
        }

        return response()->json([
            'message' => $application->status === 'Resubmitted'
                ? 'Your revised organization application has been submitted successfully.'
                : 'Your organization application has been submitted successfully.',
            'application' => [
                'application_id' => $application->application_id,
                'organization_name' => $application->organization_name,
                'email' => $application->email,
                'status' => $application->status,
                'submitted_at' => $application->submitted_at,
                'resubmission_count' => $application->resubmission_count,
            ],
        ], 201);
    }
}
