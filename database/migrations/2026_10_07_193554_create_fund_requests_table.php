<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fund_requests', function (Blueprint $table) {
            $table->id('fund_request_id');

            // Relationships
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('user_id');

            // Fund request information
            $table->string('title');
            $table->text('description');
            $table->decimal('amount_requested', 10, 2);
            $table->string('approval_status')->default('Pending');
            $table->dateTime('request_date')->useCurrent();
            $table->string('image_approval')->nullable();

            $table->timestamps();

            // Foreign keys
            $table->foreign('category_id')
                ->references('category_id')
                ->on('categories')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('user_id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_requests');
    }
};