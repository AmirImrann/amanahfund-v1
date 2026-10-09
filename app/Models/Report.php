<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    /**
     * Primary key.
     */
    protected $primaryKey = 'report_id';

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'fund_id',
        'report_type',
        'file_path',
        'generated_at',
    ];

    /**
     * Cast attributes.
     */
    protected $casts = [
        'generated_at' => 'datetime',
    ];

    /**
     * Report belongs to a central fund.
     */
    public function centralFund()
    {
        return $this->belongsTo(
            CentralFund::class,
            'fund_id',
            'fund_id'
        );
    }
}