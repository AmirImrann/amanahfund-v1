<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FundAllocation;
use App\Models\DonationTransaction;
use App\Models\FundRequest;
use App\Models\Tabung;
use App\Models\TabungLedgerEntry;
use App\Services\RandomDonationSlotAllocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FundController extends Controller
{
    public function index(Request $request)
    {
        $query = FundRequest::with([
            'organization',
            'tabung',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('organization', function ($orgQuery) use ($search) {
                        $orgQuery->where(
                            'organization_name',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        $fundRequests = $query
            ->orderBy('request_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalRequests = FundRequest::count();
        $pendingRequests = FundRequest::where('approval_status', 'Pending')->count();
        $approvedRequests = FundRequest::where('approval_status', 'Approved')->count();
        $rejectedRequests = FundRequest::where('approval_status', 'Rejected')->count();

        $search = $request->search;
        $status = $request->status;

        return view('administrator.fund-requests.index', compact(
            'fundRequests',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'search',
            'status'
        ));
    }

    public function show(FundRequest $fundRequest)
    {
        $fundRequest->load([
            'organization.user',
            'tabung',
            'invoices',
            'evidences.uploader',
            'reviewer',
            'allocation',
        ]);

        $tabung = $fundRequest->tabung;

        return view(
            'administrator.fund-requests.show',
            compact('fundRequest', 'tabung')
        );
    }

    /**
     * Approving a request reserves funds but does not deduct money.
     */
    public function approve(Request $request, FundRequest $fundRequest)
    {
        $validated = $request->validate([
            'amount_approved' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'admin_feedback' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use (
            $fundRequest,
            $validated,
            $request
        ) {
            $lockedRequest = FundRequest::where(
                'fund_request_id',
                $fundRequest->fund_request_id
            )->lockForUpdate()->firstOrFail();

            $this->ensureRequestCanBeReviewed($lockedRequest);

            if (
                (float) $validated['amount_approved'] >
                (float) $lockedRequest->amount_requested
            ) {
                throw ValidationException::withMessages([
                    'amount_approved' =>
                        'The approved amount cannot exceed the amount requested (RM ' .
                        number_format((float) $lockedRequest->amount_requested, 2) .
                        ').',
                ]);
            }

            if (!$lockedRequest->tabung_id) {
                throw ValidationException::withMessages([
                    'amount_approved' => 'This request does not have a selected Tabung.',
                ]);
            }

            $tabung = Tabung::where('tabung_id', $lockedRequest->tabung_id)
                ->lockForUpdate()
                ->first();

            if (
                !$tabung ||
                (int) $tabung->organization_id !== (int) $lockedRequest->organization_id
            ) {
                throw ValidationException::withMessages([
                    'amount_approved' => 'The selected Tabung is invalid for this organisation.',
                ]);
            }

            if ($tabung->status === 'Completed') {
                throw ValidationException::withMessages([
                    'amount_approved' => 'A Completed Tabung cannot receive new fund approvals.',
                ]);
            }

            // Successful donations only.
            $donationsCents = (int) round(
                (float) DonationTransaction::where('tabung_id', $tabung->tabung_id)
                    ->whereIn('payment_status', ['Successful', 'Success'])
                    ->whereNotNull('paid_at')
                    ->sum('total_amount') * 100
            );

            // Actual allocations only.
            $allocatedCents = (int) round(
                (float) FundAllocation::where('tabung_id', $tabung->tabung_id)
                    ->sum('allocated_amount') * 100
            );

            // Other approved requests without an allocation reserve money.
            $reservedCents = (int) round(
                (float) FundRequest::where('tabung_id', $tabung->tabung_id)
                    ->where('approval_status', 'Approved')
                    ->where('fund_request_id', '!=', $lockedRequest->fund_request_id)
                    ->whereDoesntHave('allocation')
                    ->sum('amount_approved') * 100
            );

            $requestedCents = (int) round(
                (float) $validated['amount_approved'] * 100
            );

            $remainingForApprovalCents =
                $donationsCents - $allocatedCents - $reservedCents;

            if ($requestedCents > $remainingForApprovalCents) {
                throw ValidationException::withMessages([
                    'amount_approved' =>
                        'Insufficient unreserved Tabung funds. Available for new approval: RM ' .
                        number_format(max(0, $remainingForApprovalCents) / 100, 2) . '.',
                ]);
            }

            $lockedRequest->update([
                'approval_status' => 'Approved',
                'amount_approved' => $validated['amount_approved'],
                'rejection_reason' => null,
                'admin_feedback' => $validated['admin_feedback'] ?? null,
                'reviewed_by' => $request->user()->user_id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with(
                'success',
                'Fund request approved successfully. No Tabung balance has been deducted yet.'
            );
    }

    /**
     * Allocate money from the exact Tabung selected
     * when the organisation submitted this request.
     */
    public function allocate(FundRequest $fundRequest)
    {
        DB::transaction(function () use ($fundRequest) {

            $lockedRequest = FundRequest::where(
                'fund_request_id',
                $fundRequest->fund_request_id
            )->lockForUpdate()->firstOrFail();

            if ($lockedRequest->approval_status !== 'Approved') {
                throw ValidationException::withMessages([
                    'allocation' =>
                        'Only approved fund requests can be allocated.',
                ]);
            }

            if (
                $lockedRequest->amount_approved === null ||
                (float) $lockedRequest->amount_approved <= 0
            ) {
                throw ValidationException::withMessages([
                    'allocation' =>
                        'This request does not have a valid approved amount.',
                ]);
            }

            if (
                FundAllocation::where(
                    'fund_request_id',
                    $lockedRequest->fund_request_id
                )->exists()
            ) {
                throw ValidationException::withMessages([
                    'allocation' =>
                        'This fund request has already been allocated.',
                ]);
            }

            if (!$lockedRequest->tabung_id) {
                throw ValidationException::withMessages([
                    'allocation' =>
                        'This fund request has no selected Tabung. Please review the request.',
                ]);
            }

            $tabung = Tabung::where(
                'tabung_id',
                $lockedRequest->tabung_id
            )->lockForUpdate()->first();

            if (!$tabung) {
                throw ValidationException::withMessages([
                    'allocation' => 'The selected Tabung could not be found.',
                ]);
            }

            if (
                (int) $tabung->organization_id !==
                (int) $lockedRequest->organization_id
            ) {
                throw ValidationException::withMessages([
                    'allocation' =>
                        'The selected Tabung does not belong to this organisation.',
                ]);
            }

            // Closed Tabungs stop accepting donations, but valid
            // approved financial requests can still be allocated.
            if ($tabung->status === 'Completed') {
                throw ValidationException::withMessages([
                    'allocation' => 'A Completed Tabung cannot be allocated.',
                ]);
            }

            $amountCents = (int) round(
                (float) $lockedRequest->amount_approved * 100
            );

            // Recalculate using the underlying financial records.
            $donationsCents = (int) round(
                (float) DonationTransaction::where('tabung_id', $tabung->tabung_id)
                    ->whereIn('payment_status', ['Successful', 'Success'])
                    ->whereNotNull('paid_at')
                    ->sum('total_amount') * 100
            );

            $totalAllocatedCents = (int) round(
                (float) FundAllocation::where('tabung_id', $tabung->tabung_id)
                    ->sum('allocated_amount') * 100
            );

            $balanceCents = $donationsCents - $totalAllocatedCents;

            // Do not allocate money reserved by other approved requests.
            $otherReservedCents = (int) round(
                (float) FundRequest::where('tabung_id', $tabung->tabung_id)
                    ->where('approval_status', 'Approved')
                    ->where('fund_request_id', '!=', $lockedRequest->fund_request_id)
                    ->whereDoesntHave('allocation')
                    ->sum('amount_approved') * 100
            );

            $availableForThisAllocationCents =
                $balanceCents - $otherReservedCents;

            if ($amountCents > $availableForThisAllocationCents) {
                throw ValidationException::withMessages([
                    'allocation' =>
                        'Insufficient unreserved Tabung balance. Available for this allocation: RM ' .
                        number_format(max(0, $availableForThisAllocationCents) / 100, 2) .
                        '. Required amount: RM ' .
                        number_format($amountCents / 100, 2) . '.',
                ]);
            }

            $newBalanceCents = $balanceCents - $amountCents;
            $newTotalAllocatedCents = $totalAllocatedCents + $amountCents;

            $newBalance = number_format(
                $newBalanceCents / 100,
                2,
                '.',
                ''
            );

            $allocatedAmount = number_format(
                $amountCents / 100,
                2,
                '.',
                ''
            );

            // Create the specific Fund Allocation.
            $allocation = FundAllocation::create([
                'fund_request_id' => $lockedRequest->fund_request_id,
                'tabung_id' => $tabung->tabung_id,
                'allocated_amount' => $allocatedAmount,
                'allocated_at' => now(),
            ]);

            // Keep the existing cached balance fields synchronised.
            $tabung->update([
                'total_allocated' => number_format(
                    $newTotalAllocatedCents / 100,
                    2,
                    '.',
                    ''
                ),
                'available_balance' => $newBalance,
            ]);

            // Record the actual allocation in the financial ledger.
            TabungLedgerEntry::create([
                'tabung_id' => $tabung->tabung_id,
                'entry_type' => 'Debit',
                'donation_transaction_id' => null,
                'allocation_id' => $allocation->allocation_id,
                'amount' => $allocatedAmount,
                'balance_after' => $newBalance,
                'description' =>
                    'Fund allocation for Request #' .
                    $lockedRequest->fund_request_id .
                    ' - ' . $lockedRequest->title,
                'created_at' => now(),
            ]);

            // Assign exactly the required RM10 slots to this allocation.
            // If there are insufficient slots, the whole transaction rolls back.
            $assignedSlots = app(RandomDonationSlotAllocator::class)
                ->assignSlotsToAllocation($allocation);
        });

        return redirect()
            ->back()
            ->with(
                'success',
                'Fund allocation completed successfully. The Tabung balance has been updated and the required donation slots have been assigned.'
            );
    }

    public function reject(Request $request, FundRequest $fundRequest)
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use (
            $fundRequest,
            $validated,
            $request
        ) {
            $lockedRequest = FundRequest::where(
                'fund_request_id',
                $fundRequest->fund_request_id
            )->lockForUpdate()->firstOrFail();

            $this->ensureRequestCanBeReviewed($lockedRequest);

            $lockedRequest->update([
                'approval_status' => 'Rejected',
                'amount_approved' => null,
                'rejection_reason' => $validated['rejection_reason'],
                'admin_feedback' => null,
                'reviewed_by' => $request->user()->user_id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with('success', 'Fund request rejected successfully.');
    }

    public function requestDocuments(
        Request $request,
        FundRequest $fundRequest
    ) {
        $validated = $request->validate([
            'admin_feedback' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        DB::transaction(function () use (
            $fundRequest,
            $validated,
            $request
        ) {
            $lockedRequest = FundRequest::where(
                'fund_request_id',
                $fundRequest->fund_request_id
            )->lockForUpdate()->firstOrFail();

            $this->ensureRequestCanBeReviewed($lockedRequest);

            $lockedRequest->update([
                'approval_status' => 'Additional Documents Required',
                'amount_approved' => null,
                'rejection_reason' => null,
                'admin_feedback' => $validated['admin_feedback'],
                'reviewed_by' => $request->user()->user_id,
                'reviewed_at' => now(),
            ]);
        });

        return redirect()
            ->back()
            ->with(
                'success',
                'Additional document request sent successfully.'
            );
    }

    private function ensureRequestCanBeReviewed(
        FundRequest $fundRequest
    ): void {
        $allowedStatuses = [
            'Pending',
            'Additional Documents Required',
        ];

        if (!in_array(
            $fundRequest->approval_status,
            $allowedStatuses,
            true
        )) {
            throw ValidationException::withMessages([
                'approval_status' =>
                    'This request has already been approved or rejected and cannot be reviewed again.',
            ]);
        }
    }
}
