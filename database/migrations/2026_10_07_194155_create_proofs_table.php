<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proofs', function (Blueprint $table) {
            $table->id('proof_id');

            // Relationship
            $table->unsignedBigInteger('fund_request_id');

            // Proof information
            $table->string('image_proof');
            $table->text('description')->nullable();
            $table->dateTime('uploaded_at')->useCurrent();

            $table->timestamps();

            // Foreign key
            $table->foreign('fund_request_id')
                ->references('fund_request_id')
                ->on('fund_requests')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proofs');
    }
};