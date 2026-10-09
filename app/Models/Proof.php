<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Proof extends Model
{
    use HasFactory;

    /**
     * Primary key.
     */
    protected $primaryKey = 'proof_id';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'fund_request_id',
        'image_proof',
        'description',
        'uploaded_at',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'uploaded_at' => 'datetime',
    ];

    /**
     * Proof belongs to a fund request.
     */
    public function fundRequest()
    {
        return $this->belongsTo(
            FundRequest::class,
            'fund_request_id',
            'fund_request_id'
        );
    }
}