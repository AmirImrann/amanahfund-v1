
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {

            // Fixed support configuration
            $table->boolean('fixed_support_enabled')
                ->default(false);

            $table->decimal('fixed_support_amount', 10, 2)
                ->default(0.00);

            // Percentage-based support configuration
            $table->boolean('percentage_support_enabled')
                ->default(false);

            $table->decimal('percentage_support_rate', 5, 2)
                ->default(0.00);
        });
    }

    public function down(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->dropColumn([
                'fixed_support_enabled',
                'fixed_support_amount',
                'percentage_support_enabled',
                'percentage_support_rate',
            ]);
        });
    }
};
