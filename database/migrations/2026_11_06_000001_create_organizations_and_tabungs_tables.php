<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id('organization_id');
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('organization_name');
            $table->string('registration_no')->nullable()->unique();
            $table->string('organization_type')->nullable();
            $table->text('address')->nullable();
            $table->string('contact_no')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('restrict');
        });

        Schema::create('tabungs', function (Blueprint $table) {
            $table->id('tabung_id');
            $table->unsignedBigInteger('organization_id')->unique();
            $table->decimal('total_donation', 12, 2)->default(0);
            $table->decimal('total_allocated', 12, 2)->default(0);
            $table->decimal('available_balance', 12, 2)->default(0);
            $table->timestamps();

            $table->foreign('organization_id')->references('organization_id')->on('organizations')->onDelete('restrict');
        });

        // Preserve existing organization accounts by creating a profile and one tabung for each.
        DB::table('users')->where('role', 'Organization')->orderBy('user_id')->get()->each(function ($user) {
            $now = now();

            $organizationId = DB::table('organizations')->insertGetId([
                'user_id' => $user->user_id,
                'organization_name' => $user->name,
                'address' => $user->address,
                'contact_no' => $user->phone,
                'status' => $user->status_acc ? 'Active' : 'Inactive',
                'created_at' => $now,
                'updated_at' => $now,
            ], 'organization_id');

            DB::table('tabungs')->insert([
                'organization_id' => $organizationId,
                'total_donation' => 0,
                'total_allocated' => 0,
                'available_balance' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabungs');
        Schema::dropIfExists('organizations');
    }
};
