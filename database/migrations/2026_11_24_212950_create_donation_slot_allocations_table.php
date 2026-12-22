
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_slot_allocations', function (Blueprint $table) {
            $table->id('slot_allocation_id');

            $table->unsignedBigInteger('slot_id');
            $table->unsignedBigInteger('allocation_id');

            $table->timestamps();

            // Each donation slot can only be allocated once.
            $table->unique('slot_id');

            $table->foreign('slot_id')
                ->references('slot_id')
                ->on('donation_slots')
                ->onDelete('restrict');

            $table->foreign('allocation_id')
                ->references('allocation_id')
                ->on('fund_allocations')
                ->onDelete('restrict');

            $table->index('allocation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_slot_allocations');
    }
};
