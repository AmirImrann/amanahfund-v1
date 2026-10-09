<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CentralFund extends Model
{
    use HasFactory;

    /**
     * Primary key.
     */
    protected $primaryKey = 'fund_id';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'slot_id',
        'request_id',
        'total_donation',
        'total_allocated',
        'available_balance',
        'uploaded_at',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'total_donation' => 'decimal:2',
        'total_allocated' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'uploaded_at' => 'datetime',
    ];

    /**
     * Central fund belongs to a donation slot.
     */
    public function donation()
    {
        return $this->belongsTo(
            Donation::class,
            'slot_id',
            'slot_id'
        );
    }

    /**
     * Central fund belongs to a fund request.
     */
    public function fundRequest()
    {
        return $this->belongsTo(
            FundRequest::class,
            'request_id',
            'fund_request_id'
        );
    }

    /**
     * Central fund can have reports.
     */
    public function reports()
    {
        return $this->hasMany(
            Report::class,
            'fund_id',
            'fund_id'
        );
    }
}