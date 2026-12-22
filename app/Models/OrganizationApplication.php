<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationApplication extends Model
{
    protected $table = 'organization_applications';

    protected $primaryKey = 'application_id';

    protected $fillable = [
        'applicant_name',
        'email',
        'password',
        'organization_name',
        'registration_no',
        'organization_type',
        'address',
        'contact_no',
        'description',
        'registration_document_path',
        'supporting_document_path',
        'status',
        'rejection_reason',
        'admin_feedback',
        'reviewed_by',
        'reviewed_at',
        'submitted_at',
        'resubmission_count',
        'organization_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'reviewed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'resubmission_count' => 'integer',
        ];
    }

    public function reviewer()
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by',
            'user_id'
        );
    }

    public function organization()
    {
        return $this->belongsTo(
            Organization::class,
            'organization_id',
            'organization_id'
        );
    }

    public function histories()
    {
        return $this->hasMany(
            OrganizationApplicationHistory::class,
            'application_id',
            'application_id'
        )->latest();
    }
}
