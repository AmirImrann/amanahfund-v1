<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tabung extends Model
{
    protected $primaryKey = 'tabung_id';

    protected $fillable = [
        'organization_id',
        'tabung_name',
        'description',
        'target_amount',
        'total_donation',
        'total_allocated',
        'available_balance',
        'status',
        'closed_at',
        'closed_by',
    ];

    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'total_donation' => 'decimal:2',
            'total_allocated' => 'decimal:2',
            'available_balance' => 'decimal:2',
            'closed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'tabung_id';
    }

    public function organization()
    {
        return $this->belongsTo(
            Organization::class,
            'organization_id',
            'organization_id'
        );
    }

    public function closer()
    {
        return $this->belongsTo(
            User::class,
            'closed_by',
            'user_id'
        );
    }

    public function donationTransactions()
    {
        return $this->hasMany(
            DonationTransaction::class,
            'tabung_id',
            'tabung_id'
        );
    }

    public function fundRequests()
    {
        return $this->hasMany(
            FundRequest::class,
            'tabung_id',
            'tabung_id'
        );
    }

    public function fundAllocations()
    {
        return $this->hasMany(
            FundAllocation::class,
            'tabung_id',
            'tabung_id'
        );
    }

    public function ledgerEntries()
    {
        return $this->hasMany(
            TabungLedgerEntry::class,
            'tabung_id',
            'tabung_id'
        );
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'Closed');
    }
}
