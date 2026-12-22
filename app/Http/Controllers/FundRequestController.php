<?php

namespace App\Http\Controllers;

use App\Models\FundRequest;
use App\Models\FundRequestInvoice;
use App\Models\FundRequestEvidence;
use App\Models\Organization;
use App\Models\Tabung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class FundRequestController extends Controller
{
    /**
     * Retrieve active Tabungs belonging to the authenticated organisation.
     */
    public function tabungs(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'Organization') {
            return response()->json([
                'message' => 'Unauthorized access.',
            ], 403);
        }

        $organization = Organization::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$organization) {
            return response()->json([
                'message' => 'Organization profile not found.',
            ], 404);
        }

        if ($organization->status !== 'Active') {
            return response()->json([
                'message' => 'Your organization account is not active.',
            ], 403);
        }

        $tabungs = Tabung::where(
            'organization_id',
            $organization->organization_id
        )
            ->where('status', 'Active')
            ->orderBy('tabung_id')
            ->get([
                'tabung_id',
                'organization_id',
                'tabung_name',
                'description',
                'target_amount',
                'total_donation',
                'total_allocated',
                'available_balance',
                'status',
            ]);

        return response()->json([
            'message' => 'Active Tabungs retrieved successfully.',
            'data' => $tabungs,
        ], 200);
    }

    /**
     * Submit a new fund request with optional documents.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'Organization') {
            return response()->json([
                'message' => 'Only organization accounts can submit fund requests.',
            ], 403);
        }

        $organization = Organization::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$organization) {
            return response()->json([
                'message' => 'Organization profile not found.',
            ], 404);
        }

        if ($organization->status !== 'Active') {
            return response()->json([
                'message' => 'Your organization account is not active.',
            ], 403);
        }

        $validated = $request->validate([
            'tabung_id' => [
                'required',
                'integer',
                'exists:tabungs,tabung_id',
            ],
            'category_id' => [
                'required',
                'exists:categories,category_id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'amount_requested' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'invoice_files' => [
                'sometimes',
                'array',
                'max:5',
            ],
            'invoice_files.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
            'evidence_files' => [
                'sometimes',
                'array',
                'max:5',
            ],
            'evidence_files.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $tabung = Tabung::where(
            'tabung_id',
            $validated['tabung_id']
        )
            ->where(
                'organization_id',
                $organization->organization_id
            )
            ->where('status', 'Active')
            ->first();

        if (!$tabung) {
            return response()->json([
                'message' => 'The selected Tabung is unavailable or does not belong to your organisation.',
            ], 422);
        }

        $storedPaths = [];

        try {
            $fundRequest = DB::transaction(function () use (
                $validated,
                $request,
                $user,
                $organization,
                $tabung,
                &$storedPaths
            ) {
                $lockedTabung = Tabung::where(
                    'tabung_id',
                    $tabung->tabung_id
                )
                    ->where(
                        'organization_id',
                        $organization->organization_id
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$lockedTabung || $lockedTabung->status !== 'Active') {
                    throw new RuntimeException(
                        'The selected Tabung is no longer available.'
                    );
                }

                $fundRequest = FundRequest::create([
                    'organization_id' => $organization->organization_id,
                    'tabung_id' => $lockedTabung->tabung_id,
                    'user_id' => $user->user_id,
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'amount_requested' => $validated['amount_requested'],
                    'approval_status' => 'Pending',
                    'request_date' => now(),
                ]);

                foreach ($request->file('invoice_files', []) as $file) {
                    $path = $file->store(
                        'fund-request-invoices',
                        'public'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'Unable to store invoice document.'
                        );
                    }

                    $storedPaths[] = $path;

                    FundRequestInvoice::create([
                        'fund_request_id' => $fundRequest->fund_request_id,
                        'file_path' => $path,
                        'original_filename' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'submission_stage' => 'Initial Submission',
                        'uploaded_at' => now(),
                    ]);
                }

                foreach ($request->file('evidence_files', []) as $file) {
                    $path = $file->store(
                        'fund-request-evidences',
                        'public'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'Unable to store supporting document.'
                        );
                    }

                    $storedPaths[] = $path;

                    FundRequestEvidence::create([
                        'fund_request_id' => $fundRequest->fund_request_id,
                        'file_path' => $path,
                        'original_filename' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'description' => null,
                        'uploaded_by' => $user->user_id,
                        'submission_stage' => 'Initial Submission',
                        'uploaded_at' => now(),
                    ]);
                }

                return $fundRequest;
            });

            return response()->json([
                'message' => 'Fund request submitted successfully.',
                'data' => $fundRequest->load('tabung'),
                'documents' => [
                    'invoices' => count(
                        $request->file('invoice_files', [])
                    ),
                    'supporting_documents' => count(
                        $request->file('evidence_files', [])
                    ),
                ],
            ], 201);

        } catch (Throwable $e) {
            if (!empty($storedPaths)) {
                Storage::disk('public')->delete($storedPaths);
            }

            report($e);

            return response()->json([
                'message' => $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Unable to submit fund request. Please try again.',
            ], $e instanceof RuntimeException ? 422 : 500);
        }
    }

    /**
     * Retrieve organisation fund request history.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'Organization') {
            return response()->json([
                'message' => 'Unauthorized access.',
            ], 403);
        }

        $organization = Organization::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$organization) {
            return response()->json([
                'message' => 'Organization profile not found.',
            ], 404);
        }

        $fundRequests = FundRequest::with('tabung')
            ->where('user_id', $user->user_id)
            ->where('organization_id', $organization->organization_id)
            ->orderBy('request_date', 'desc')
            ->get([
                'fund_request_id',
                'organization_id',
                'tabung_id',
                'category_id',
                'user_id',
                'title',
                'description',
                'amount_requested',
                'amount_approved',
                'approval_status',
                'rejection_reason',
                'admin_feedback',
                'request_date',
                'image_approval',
            ]);

        return response()->json([
            'message' => 'Fund requests retrieved successfully.',
            'data' => $fundRequests,
        ], 200);
    }

    /**
     * Upload additional documents requested by Admin.
     */
    public function uploadAdditionalDocuments(
        Request $request,
        $fundRequestId
    ) {
        $user = $request->user();

        if (!$user || $user->role !== 'Organization') {
            return response()->json([
                'message' => 'Unauthorized access.',
            ], 403);
        }

        $organization = Organization::where(
            'user_id',
            $user->user_id
        )->first();

        if (!$organization || $organization->status !== 'Active') {
            return response()->json([
                'message' => 'Active organization profile not found.',
            ], 403);
        }

        $fundRequest = FundRequest::where(
            'fund_request_id',
            $fundRequestId
        )
            ->where('user_id', $user->user_id)
            ->where('organization_id', $organization->organization_id)
            ->first();

        if (!$fundRequest) {
            return response()->json([
                'message' => 'Fund request not found.',
            ], 404);
        }

        if (
            $fundRequest->approval_status !==
            'Additional Documents Required'
        ) {
            return response()->json([
                'message' => 'Additional documents are not currently requested for this fund request.',
            ], 422);
        }

        $validated = $request->validate([
            'invoice_files' => [
                'sometimes',
                'array',
                'max:5',
            ],
            'invoice_files.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
            'evidence_files' => [
                'sometimes',
                'array',
                'max:5',
            ],
            'evidence_files.*' => [
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $invoiceFiles = $request->file('invoice_files', []);
        $evidenceFiles = $request->file('evidence_files', []);

        if (
            count($invoiceFiles) === 0 &&
            count($evidenceFiles) === 0
        ) {
            return response()->json([
                'message' => 'Please select at least one additional document.',
            ], 422);
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use (
                $fundRequestId,
                $user,
                $invoiceFiles,
                $evidenceFiles,
                &$storedPaths
            ) {
                $lockedRequest = FundRequest::where(
                    'fund_request_id',
                    $fundRequestId
                )->lockForUpdate()->first();

                if (
                    !$lockedRequest ||
                    $lockedRequest->approval_status !==
                    'Additional Documents Required'
                ) {
                    throw new RuntimeException(
                        'This fund request is no longer accepting additional documents.'
                    );
                }

                foreach ($invoiceFiles as $file) {
                    $path = $file->store(
                        'fund-request-invoices',
                        'public'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'Unable to store additional invoice document.'
                        );
                    }

                    $storedPaths[] = $path;

                    FundRequestInvoice::create([
                        'fund_request_id' => $fundRequestId,
                        'file_path' => $path,
                        'original_filename' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'submission_stage' => 'Additional Submission',
                        'uploaded_at' => now(),
                    ]);
                }

                foreach ($evidenceFiles as $file) {
                    $path = $file->store(
                        'fund-request-evidences',
                        'public'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'Unable to store additional supporting document.'
                        );
                    }

                    $storedPaths[] = $path;

                    FundRequestEvidence::create([
                        'fund_request_id' => $fundRequestId,
                        'file_path' => $path,
                        'original_filename' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'description' => null,
                        'uploaded_by' => $user->user_id,
                        'submission_stage' => 'Additional Submission',
                        'uploaded_at' => now(),
                    ]);
                }

                $lockedRequest->approval_status = 'Pending';
                $lockedRequest->save();
            });

            return response()->json([
                'message' => 'Additional documents uploaded successfully. Your fund request has been resubmitted for Admin review.',
                'fund_request_id' => $fundRequestId,
                'documents' => [
                    'invoices' => count($invoiceFiles),
                    'supporting_documents' => count($evidenceFiles),
                ],
            ], 200);

        } catch (Throwable $e) {
            if (!empty($storedPaths)) {
                Storage::disk('public')->delete($storedPaths);
            }

            report($e);

            return response()->json([
                'message' => $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Unable to upload additional documents. Please try again.',
            ], $e instanceof RuntimeException ? 422 : 500);
        }
    }
}
