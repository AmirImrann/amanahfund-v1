<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'status_acc',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_acc' => 'boolean',
        ];
    }

    // Organization profile
    public function organization()
    {
        return $this->hasOne(Organization::class, 'user_id', 'user_id');
    }

    // Donation transactions made by donor
    public function donationTransactions()
    {
        return $this->hasMany(DonationTransaction::class, 'user_id', 'user_id');
    }

    // Fund requests reviewed by admin
    public function reviewedFundRequests()
    {
        return $this->hasMany(FundRequest::class, 'reviewed_by', 'user_id');
    }

    // Evidence uploaded by user
    public function uploadedEvidences()
    {
        return $this->hasMany(FundRequestEvidence::class, 'uploaded_by', 'user_id');
    }
}
