<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FundRequestInvoice extends Model
{
    protected $primaryKey = 'invoice_id';

    protected $fillable = [
        'fund_request_id',
        'file_path',
        'original_filename',
        'mime_type',
        'submission_stage',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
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
}
