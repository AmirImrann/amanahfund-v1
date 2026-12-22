<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationApplication;
use App\Models\OrganizationApplicationHistory;
use App\Models\Tabung;
use App\Models\User;
use App\Services\OrganizationApplicationMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrganizationApplicationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');

        $allowedStatuses = [
            '', 'Pending', 'Resubmitted', 'Approved', 'Rejected'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        $applications = OrganizationApplication::query()
            ->when($status !== '', fn ($query) =>
                $query->where('status', $status)
            )
            ->orderByRaw("
                CASE
                    WHEN status = 'Pending' THEN 1
                    WHEN status = 'Resubmitted' THEN 2
                    ELSE 3
                END
            ")
            ->orderByDesc('submitted_at')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'Pending' => OrganizationApplication::where('status', 'Pending')->count(),
            'Resubmitted' => OrganizationApplication::where('status', 'Resubmitted')->count(),
            'Approved' => OrganizationApplication::where('status', 'Approved')->count(),
            'Rejected' => OrganizationApplication::where('status', 'Rejected')->count(),
        ];

        return view(
            'administrator.organization-applications.index',
            compact('applications', 'status', 'counts')
        );
    }

    public function show(OrganizationApplication $application)
    {
        $application->load([
            'reviewer',
            'histories.performer',
        ]);

        return view(
            'administrator.organization-applications.show',
            compact('application')
        );
    }

    public function downloadDocument(
        OrganizationApplication $application,
        string $document
    ) {
        $allowedDocuments = ['registration', 'supporting'];

        abort_unless(in_array($document, $allowedDocuments, true), 404);

        $path = $document === 'registration'
            ? $application->registration_document_path
            : $application->supporting_document_path;

        abort_unless(
            $path && Storage::disk('local')->exists($path),
            404
        );

        $stream = Storage::disk('local')->readStream($path);

        abort_if($stream === false, 404);

        return response()->streamDownload(function () use ($stream) {
            try {
                fpassthru($stream);
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }, basename($path));
    }

    public function approve(
        OrganizationApplication $application,
        OrganizationApplicationMailer $mailer
    ) {
        DB::transaction(function () use ($application) {
            $application = OrganizationApplication::where(
                'application_id',
                $application->application_id
            )->lockForUpdate()->firstOrFail();

            if (!in_array($application->status, ['Pending', 'Resubmitted'], true)) {
                abort(422, 'This application has already been reviewed.');
            }

            if (
                User::where('email', $application->email)->exists() ||
                Organization::where(
                    'registration_no',
                    $application->registration_no
                )->exists()
            ) {
                abort(422, 'An account or organization with these details already exists.');
            }

            $user = User::create([
                'name' => $application->organization_name,
                'email' => $application->email,
                'password' => $application->password,
                'role' => 'Organization',
                'phone' => $application->contact_no,
                'address' => $application->address,
                'status_acc' => true,
            ]);

            $organization = Organization::create([
                'user_id' => $user->user_id,
                'organization_name' => $application->organization_name,
                'registration_no' => $application->registration_no,
                'organization_type' => $application->organization_type,
                'address' => $application->address,
                'contact_no' => $application->contact_no,
                'description' => $application->description,
                'status' => 'Active',
            ]);

            Tabung::create([
                'organization_id' => $organization->organization_id,
                'tabung_name' => 'General Fund',
                'description' => 'Initial organization fund.',
                'target_amount' => 0,
                'total_donation' => 0,
                'total_allocated' => 0,
                'available_balance' => 0,
                'status' => 'Active',
            ]);

            $previousStatus = $application->status;

            $application->update([
                'status' => 'Approved',
                'rejection_reason' => null,
                'admin_feedback' => null,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'organization_id' => $organization->organization_id,
            ]);

            OrganizationApplicationHistory::create([
                'application_id' => $application->application_id,
                'action' => 'Approved',
                'previous_status' => $previousStatus,
                'new_status' => 'Approved',
                'remarks' => 'Application approved and organization account created.',
                'performed_by' => auth()->id(),
            ]);
        });

        // Send email only after the database transaction succeeds.
        $application->refresh();
        $mailer->approved($application);

        return redirect()
            ->route('admin.organization-applications.show', $application)
            ->with('success', 'Application approved. Organization account and initial Tabung created. Applicant notification email has been processed.');
    }

    public function reject(
        Request $request,
        OrganizationApplication $application,
        OrganizationApplicationMailer $mailer
    ) {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:5000'],
        ]);

        DB::transaction(function () use ($application, $validated) {
            $application = OrganizationApplication::where(
                'application_id',
                $application->application_id
            )->lockForUpdate()->firstOrFail();

            if (!in_array($application->status, ['Pending', 'Resubmitted'], true)) {
                abort(422, 'This application has already been reviewed.');
            }

            $previousStatus = $application->status;

            $application->update([
                'status' => 'Rejected',
                'rejection_reason' => $validated['rejection_reason'],
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            OrganizationApplicationHistory::create([
                'application_id' => $application->application_id,
                'action' => 'Rejected',
                'previous_status' => $previousStatus,
                'new_status' => 'Rejected',
                'remarks' => $validated['rejection_reason'],
                'performed_by' => auth()->id(),
            ]);
        });

        // Send email only after the database transaction succeeds.
        $application->refresh();
        $mailer->rejected($application);

        return redirect()
            ->route('admin.organization-applications.show', $application)
            ->with('success', 'Application rejected. The rejection reason has been recorded and an applicant notification email has been processed.');
    }
}
