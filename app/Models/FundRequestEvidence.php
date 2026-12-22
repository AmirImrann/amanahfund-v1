<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FundRequestEvidence extends Model
{
        protected $table = 'fund_request_evidences';
        protected $primaryKey = 'evidence_id';

    protected $fillable = [
        'fund_request_id',
        'file_path',
        'original_filename',
        'mime_type',
        'description',
        'uploaded_by',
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

    public function uploader()
    {
        return $this->belongsTo(
            User::class,
            'uploaded_by',
            'user_id'
        );
    }
}
