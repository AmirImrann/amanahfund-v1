<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Donation extends Model
{
    use HasFactory;

    /**
     * Primary key.
     */
    protected $primaryKey = 'slot_id';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'donated_at',
        'payment_status',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'donated_at' => 'datetime',
    ];

    /**
     * Donation belongs to a user (Donor).
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }

    /**
     * Donation belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(
            Category::class,
            'category_id',
            'category_id'
        );
    }

    /**
     * Donation can be allocated to central funds.
     */
    public function centralFunds()
    {
        return $this->hasMany(
            CentralFund::class,
            'slot_id',
            'slot_id'
        );
    }
}