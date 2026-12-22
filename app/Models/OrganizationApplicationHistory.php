<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationApplicationHistory extends Model
{
    protected $table = 'organization_application_histories';

    protected $primaryKey = 'history_id';

    protected $fillable = [
        'application_id',
        'action',
        'previous_status',
        'new_status',
        'remarks',
        'performed_by',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function application()
    {
        return $this->belongsTo(
            OrganizationApplication::class,
            'application_id',
            'application_id'
        );
    }

    public function performer()
    {
        return $this->belongsTo(
            User::class,
            'performed_by',
            'user_id'
        );
    }
}
