<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TabungLedgerEntry extends Model
{
    protected $primaryKey = 'ledger_id';

    public $timestamps = false;

    protected $fillable = [
        'tabung_id',
        'entry_type',
        'donation_transaction_id',
        'allocation_id',
        'amount',
        'balance_after',
        'description',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function tabung()
    {
        return $this->belongsTo(
            Tabung::class,
            'tabung_id',
            'tabung_id'
        );
    }

    public function donationTransaction()
    {
        return $this->belongsTo(
            DonationTransaction::class,
            'donation_transaction_id',
            'transaction_id'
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
