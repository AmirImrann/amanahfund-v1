<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperatingSupportTransaction extends Model
{
    protected $table = 'operating_support_transactions';

    protected $fillable = [
        'transaction_code',
        'supporter_id',
        'supporter_name',
        'supporter_email',
        'amount',
        'payment_method',
        'payment_reference',
        'payment_status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    // Relationship with registered supporter
    public function supporter(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'supporter_id',
            'user_id'
        );
    }
}
