<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();

            // Donor operating-support configuration
            $table->enum('support_mode', [
                'fixed',
                'optional',
                'disabled'
            ])->default('optional');

            $table->decimal('support_amount', 10, 2)
                ->default(0.50);

            // Separate operating-support page
            $table->boolean('direct_support_enabled')
                ->default(true);

            // Admin who last updated the settings
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('updated_by')
                ->references('user_id')
                ->on('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
