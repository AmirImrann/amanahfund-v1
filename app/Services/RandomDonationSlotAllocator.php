<?php

namespace App\Services;

use App\Models\DonationSlot;
use App\Models\DonationSlotAllocation;
use App\Models\FundAllocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RandomDonationSlotAllocator
{
    /**
     * Randomly assign the exact number of eligible RM10 slots
     * to one specific Fund Allocation.
     */
    public function assignSlotsToAllocation(
        FundAllocation $allocation
    ): int {
        return DB::transaction(function () use ($allocation) {

            // Lock the allocation to prevent concurrent processing.
            $allocation = FundAllocation::query()
                ->where('allocation_id', $allocation->allocation_id)
                ->lockForUpdate()
                ->firstOrFail();

            $allocation->loadMissing('fundRequest', 'tabung');

            // Verify that the allocation and Fund Request
            // belong to the same Tabung.
            if (
                !$allocation->fundRequest ||
                (int) $allocation->fundRequest->tabung_id
                    !== (int) $allocation->tabung_id
            ) {
                throw ValidationException::withMessages([
                    'allocation' => 'The allocation and Fund Request Tabung do not match.',
                ]);
            }

            // Convert the allocation amount into integer cents.
            $amountCents = (int) round(
                (float) $allocation->allocated_amount * 100
            );

            // Each donation slot represents exactly RM10.
            $slotValueCents = 1000;

            if ($amountCents <= 0 || $amountCents % $slotValueCents !== 0) {
                throw ValidationException::withMessages([
                    'allocation' => 'The allocation amount must be a positive multiple of RM10.',
                ]);
            }

            // Calculate the exact number of required slots.
            $requiredSlots = intdiv(
                $amountCents,
                $slotValueCents
            );

            // Prevent duplicate processing of the same allocation.
            $existingAssignments = DonationSlotAllocation::query()
                ->where('allocation_id', $allocation->allocation_id)
                ->count();

            if ($existingAssignments > 0) {
                throw ValidationException::withMessages([
                    'allocation' => 'Donation slots have already been assigned to this allocation.',
                ]);
            }

            // Select eligible slots from the exact Tabung.
            // Only successful, paid RM10 slots are eligible.
            // Already assigned slots are excluded.
            $eligibleSlots = DonationSlot::query()
                ->where('slot_amount', 10.00)
                ->whereHas('transaction', function ($query) use ($allocation) {
                    $query->where(
                        'tabung_id',
                        $allocation->tabung_id
                    )
                    ->whereIn('payment_status', [
                        'Successful',
                        'Success',
                    ])
                    ->whereNotNull('paid_at');
                })
                ->whereDoesntHave('slotAllocation')
                ->inRandomOrder()
                ->limit($requiredSlots)
                ->lockForUpdate()
                ->get();

            // Do not create partial assignments.
            if ($eligibleSlots->count() < $requiredSlots) {
                throw ValidationException::withMessages([
                    'allocation' => 'Insufficient eligible RM10 donation slots in this Tabung. Required: '
                        . $requiredSlots
                        . ', available: '
                        . $eligibleSlots->count()
                        . '.',
                ]);
            }

            // Link each randomly selected slot to this allocation.
            foreach ($eligibleSlots as $slot) {
                DonationSlotAllocation::create([
                    'slot_id' => $slot->slot_id,
                    'allocation_id' => $allocation->allocation_id,
                ]);
            }

            return $eligibleSlots->count();
        });
    }
}
