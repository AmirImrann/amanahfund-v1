<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    /**
     * Primary key.
     */
    protected $primaryKey = 'category_id';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Category's fund requests.
     */
    public function fundRequests()
    {
        return $this->hasMany(
            FundRequest::class,
            'category_id',
            'category_id'
        );
    }

    /**
     * Category's donations.
     */
    public function donations()
    {
        return $this->hasMany(
            Donation::class,
            'category_id',
            'category_id'
        );
    }
}