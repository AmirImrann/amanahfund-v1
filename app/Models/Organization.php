<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $primaryKey = 'organization_id';

    protected $fillable = [
        'user_id',
        'organization_name',
        'registration_no',
        'organization_type',
        'address',
        'contact_no',
        'description',
        'status',
        'profile_image',
        'cover_image',
    ];

    public function getRouteKeyName(): string
    {
        return 'organization_id';
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }

    public function tabungs()
    {
        return $this->hasMany(
            Tabung::class,
            'organization_id',
            'organization_id'
        );
    }

    /*
     * Temporary compatibility relationship.
     * New code must use tabungs() and select a specific Tabung.
     */
    public function tabung()
    {
        return $this->hasOne(
            Tabung::class,
            'organization_id',
            'organization_id'
        );
    }

    public function fundRequests()
    {
        return $this->hasMany(
            FundRequest::class,
            'organization_id',
            'organization_id'
        );
    }
}
