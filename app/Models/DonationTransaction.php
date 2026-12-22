<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationTransaction extends Model
{
    protected $primaryKey = 'transaction_id';

    protected $fillable = [
        'user_id',
        'tabung_id',
        'transaction_reference',
        'slot_quantity',
        'total_amount',
        'payment_method',
        'payment_status',
        'payment_reference',
        'is_anonymous',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'is_anonymous' => 'boolean',
            'paid_at' => 'datetime',
        ];
    }

    public function donor()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function tabung()
    {
        return $this->belongsTo(Tabung::class, 'tabung_id', 'tabung_id');
    }

    public function slots()
    {
        return $this->hasMany(
            DonationSlot::class,
            'transaction_id',
            'transaction_id'
        );
    }
}
