<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id('slot_id');

            // Relationships
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('category_id');

            // Donation information
            $table->decimal('amount', 10, 2)->default(10.00);
            $table->dateTime('donated_at')->useCurrent();
            $table->string('payment_status')->default('Pending');

            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('category_id')
                ->references('category_id')
                ->on('categories')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};