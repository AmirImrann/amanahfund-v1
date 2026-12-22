<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_financial_ledger', function (Blueprint $table) {
            $table->id();

            // Financial transaction reference
            $table->string('reference_type', 50);
            $table->unsignedBigInteger('reference_id')->nullable();

            // Financial movement
            $table->enum('entry_type', ['credit', 'debit']);
            $table->decimal('amount', 12, 2);

            $table->text('description')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Useful for financial reporting
            $table->index(['reference_type', 'reference_id']);
            $table->index('entry_type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_financial_ledger');
    }
};
