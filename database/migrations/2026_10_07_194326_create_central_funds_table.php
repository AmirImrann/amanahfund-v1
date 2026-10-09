<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('central_funds', function (Blueprint $table) {
            $table->id('fund_id');

            // Relationships
            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('request_id');

            // Central fund information
            $table->decimal('total_donation', 10, 2)->default(0.00);
            $table->decimal('total_allocated', 10, 2)->default(0.00);
            $table->decimal('available_balance', 10, 2)->default(0.00);
            $table->dateTime('uploaded_at')->useCurrent();

            $table->timestamps();

            // Foreign keys
            $table->foreign('slot_id')
                ->references('slot_id')
                ->on('donations')
                ->onDelete('cascade');

            $table->foreign('request_id')
                ->references('fund_request_id')
                ->on('fund_requests')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('central_funds');
    }
};