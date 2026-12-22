<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformFinancialLedger extends Model
{
    protected $table = 'platform_financial_ledger';

    public $timestamps = false;

    protected $fillable = [
        'reference_type',
        'reference_id',
        'entry_type',
        'amount',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }
}
