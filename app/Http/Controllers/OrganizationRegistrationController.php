<?php

namespace App\Http\Controllers;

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

class OrganizationRegistrationController extends Controller
{
    public function create()
    {
        return view('organization.register');
    }

    public function store(
        Request $request,
        OrganizationApplicationMailer $mailer
    ) {
        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'registration_no' => ['required', 'string', 'max:255'],
            'organization_type' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'contact_no' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:5000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'registration_document' => [
                'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'
            ],
            'supporting_document' => [
                'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'
            ],
            'terms' => ['accepted'],
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
            'registration_document.required' => 'Please upload your organisation registration document.',
            'terms.accepted' => 'You must agree to the application declaration.',
        ]);

        $email = strtolower(trim($validated['email']));
        $registrationNo = trim($validated['registration_no']);

        if (User::where('email', $email)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'This email address is already registered to an existing account.',
            ]);
        }

        if (Organization::where('registration_no', $registrationNo)->exists()) {
            throw ValidationException::withMessages([
                'registration_no' => 'This organisation registration number is already registered.',
            ]);
        }

        $existingApplication = OrganizationApplication::where('email', $email)
            ->first();

        if (
            $existingApplication &&
            $existingApplication->status !== 'Rejected'
        ) {
            throw ValidationException::withMessages([
                'email' => 'An application already exists for this email address. Only rejected applications may be resubmitted.',
            ]);
        }

        $registrationQuery = OrganizationApplication::where(
            'registration_no',
            $registrationNo
        );

        if ($existingApplication) {
            $registrationQuery->where(
                'application_id',
                '!=',
                $existingApplication->application_id
            );
        }

        if ($registrationQuery->exists()) {
            throw ValidationException::withMessages([
                'registration_no' => 'This registration number has already been used in another application.',
            ]);
        }

        $oldRegistrationPath = $existingApplication?->registration_document_path;
        $oldSupportingPath = $existingApplication?->supporting_document_path;

        $registrationPath = $request->file('registration_document')
            ->store('organization-applications', 'local');

        $supportingPath = $oldSupportingPath;

        if ($request->hasFile('supporting_document')) {
            $supportingPath = $request->file('supporting_document')
                ->store('organization-applications', 'local');
        }

        try {
            $application = DB::transaction(function () use (
                $validated,
                $email,
                $registrationNo,
                $existingApplication,
                $registrationPath,
                $supportingPath
            ) {
                $isResubmission = $existingApplication !== null;

                if ($isResubmission) {
                    $application = OrganizationApplication::where(
                        'application_id',
                        $existingApplication->application_id
                    )->lockForUpdate()->firstOrFail();

                    if ($application->status !== 'Rejected') {
                        throw ValidationException::withMessages([
                            'email' => 'This application is no longer eligible for resubmission.',
                        ]);
                    }

                    $previousStatus = $application->status;

                    $application->update([
                        'applicant_name' => $validated['applicant_name'],
                        'email' => $email,
                        'password' => Hash::make($validated['password']),
                        'organization_name' => trim($validated['organization_name']),
                        'registration_no' => $registrationNo,
                        'organization_type' => $validated['organization_type'],
                        'address' => $validated['address'],
                        'contact_no' => $validated['contact_no'],
                        'description' => $validated['description'] ?? null,
                        'registration_document_path' => $registrationPath,
                        'supporting_document_path' => $supportingPath,
                        'status' => 'Resubmitted',
                        'rejection_reason' => null,
                        'admin_feedback' => null,
                        'reviewed_by' => null,
                        'reviewed_at' => null,
                        'submitted_at' => now(),
                        'resubmission_count' => $application->resubmission_count + 1,
                    ]);

                    OrganizationApplicationHistory::create([
                        'application_id' => $application->application_id,
                        'action' => 'Resubmitted',
                        'previous_status' => $previousStatus,
                        'new_status' => 'Resubmitted',
                        'remarks' => 'Organisation submitted a revised application through the website.',
                        'performed_by' => null,
                        'metadata' => [
                            'resubmission_count' => $application->resubmission_count,
                        ],
                    ]);
                } else {
                    $application = OrganizationApplication::create([
                        'applicant_name' => $validated['applicant_name'],
                        'email' => $email,
                        'password' => Hash::make($validated['password']),
                        'organization_name' => trim($validated['organization_name']),
                        'registration_no' => $registrationNo,
                        'organization_type' => $validated['organization_type'],
                        'address' => $validated['address'],
                        'contact_no' => $validated['contact_no'],
                        'description' => $validated['description'] ?? null,
                        'registration_document_path' => $registrationPath,
                        'supporting_document_path' => $supportingPath,
                        'status' => 'Pending',
                        'submitted_at' => now(),
                        'resubmission_count' => 0,
                    ]);

                    OrganizationApplicationHistory::create([
                        'application_id' => $application->application_id,
                        'action' => 'Submitted',
                        'previous_status' => null,
                        'new_status' => 'Pending',
                        'remarks' => 'Organisation submitted a new application through the AmanahFund website.',
                        'performed_by' => null,
                    ]);
                }

                return $application;
            });
        } catch (\Throwable $exception) {
            if ($registrationPath) {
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

        // Delete replaced documents only after the transaction succeeds.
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

        return redirect()
            ->route('organization.register.success')
            ->with('application_reference', $application->application_id)
            ->with('application_email', $application->email)
            ->with('application_resubmitted', $application->status === 'Resubmitted');
    }

    public function success()
    {
        if (!session()->has('application_reference')) {
            return redirect()->route('organization.register');
        }

        return view('organization.register-success');
    }
}
