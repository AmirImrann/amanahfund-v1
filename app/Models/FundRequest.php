<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FundRequest extends Model
{
    use HasFactory;

    protected $table = 'fund_requests';

    protected $primaryKey = 'fund_request_id';

    protected $fillable = [
        'organization_id',
        'tabung_id',
        'user_id',
        'category_id',
        'title',
        'description',
        'amount_requested',
        'amount_approved',
        'approval_status',
        'rejection_reason',
        'admin_feedback',
        'request_date',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'amount_requested' => 'decimal:2',
        'amount_approved' => 'decimal:2',
        'request_date' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(
            Organization::class,
            'organization_id',
            'organization_id'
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

    public function invoices()
    {
        return $this->hasMany(
            FundRequestInvoice::class,
            'fund_request_id',
            'fund_request_id'
        );
    }

    public function evidences()
    {
        return $this->hasMany(
            FundRequestEvidence::class,
            'fund_request_id',
            'fund_request_id'
        );
    }

    public function allocation()
    {
        return $this->hasOne(
            FundAllocation::class,
            'fund_request_id',
            'fund_request_id'
        );
    }

    public function reviewer()
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by',
            'user_id'
        );
    }
}
