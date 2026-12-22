<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformSetting extends Model
{
    protected $table = 'platform_settings';

    protected $fillable = [
        'support_mode',
        'support_amount',
        'fixed_support_enabled',
        'fixed_support_amount',
        'percentage_support_enabled',
        'percentage_support_rate',
        'direct_support_enabled',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'support_amount' => 'decimal:2',
            'fixed_support_enabled' => 'boolean',
            'fixed_support_amount' => 'decimal:2',
            'percentage_support_enabled' => 'boolean',
            'percentage_support_rate' => 'decimal:2',
            'direct_support_enabled' => 'boolean',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by', 'user_id');
    }
}
