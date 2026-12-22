<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operating_support_transactions', function (Blueprint $table) {
            $table->id();

            $table->string('transaction_code', 50)->unique();

            // Supporter information
            $table->unsignedBigInteger('supporter_id')->nullable();

            $table->foreign('supporter_id')
                    ->references('user_id')
                    ->on('users')
                    ->nullOnDelete();
            $table->string('supporter_name', 150)->nullable();
            $table->string('supporter_email', 150)->nullable();

            // Payment information
            $table->decimal('amount', 10, 2);

            $table->string('payment_method', 50)->default('Card');

            $table->string('payment_reference', 150)
                ->nullable()
                ->unique();

            $table->string('payment_status', 30)->default('Pending');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index('payment_status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operating_support_transactions');
    }
};
