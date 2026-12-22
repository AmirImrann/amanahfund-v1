<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FundAllocation extends Model
{
    protected $primaryKey = 'allocation_id';

    protected $fillable = [
        'fund_request_id',
        'tabung_id',
        'allocated_amount',
        'allocated_at',
    ];

    protected function casts(): array
    {
        return [
            'allocated_amount' => 'decimal:2',
            'allocated_at' => 'datetime',
        ];
    }

    public function fundRequest()
    {
        return $this->belongsTo(
            FundRequest::class,
            'fund_request_id',
            'fund_request_id'
        );
    }

    public function tabung()
    {
        return $this->belongsTo(
            Tabung::class,
            'tabung_id',
            'tabung_id'
        );
    }

    public function ledgerEntry()
    {
        return $this->hasOne(
            TabungLedgerEntry::class,
            'allocation_id',
            'allocation_id'
        );
    }

    public function slotAllocations()
{
    return $this->hasMany(
        DonationSlotAllocation::class,
        'allocation_id',
        'allocation_id'
    );
}
}
