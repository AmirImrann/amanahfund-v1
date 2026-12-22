<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationSlotAllocation extends Model
{
    protected $table = 'donation_slot_allocations';

    protected $primaryKey = 'slot_allocation_id';

    protected $fillable = [
        'slot_id',
        'allocation_id',
    ];

    public function donationSlot()
    {
        return $this->belongsTo(
            DonationSlot::class,
            'slot_id',
            'slot_id'
        );
    }

    public function fundAllocation()
    {
        return $this->belongsTo(
            FundAllocation::class,
            'allocation_id',
            'allocation_id'
        );
    }
}
