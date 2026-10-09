<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id('report_id');

            // Relationship
            $table->unsignedBigInteger('fund_id');

            // Report information
            $table->string('report_type');
            $table->string('file_path')->nullable();
            $table->dateTime('generated_at')->useCurrent();

            $table->timestamps();

            // Foreign key
            $table->foreign('fund_id')
                ->references('fund_id')
                ->on('central_funds')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};