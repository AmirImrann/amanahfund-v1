<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FundRequest extends Model
{
    use HasFactory;

    /**
     * Primary key.
     */
    protected $primaryKey = 'fund_request_id';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'description',
        'amount_requested',
        'approval_status',
        'request_date',
        'image_approval',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'amount_requested' => 'decimal:2',
        'request_date' => 'datetime',
    ];

    /**
     * Fund request belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(
            Category::class,
            'category_id',
            'category_id'
        );
    }

    /**
     * Fund request belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'user_id'
        );
    }

    /**
     * Fund request can have proofs.
     */
    public function proofs()
    {
        return $this->hasMany(
            Proof::class,
            'fund_request_id',
            'fund_request_id'
        );
    }

    /**
     * Fund request can have central fund allocations.
     */
    public function centralFunds()
    {
        return $this->hasMany(
            CentralFund::class,
            'request_id',
            'fund_request_id'
        );
    }
}