<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (!Schema::hasColumn('organizations', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }

            if (!Schema::hasColumn('organizations', 'cover_image')) {
                $table->string('cover_image')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            if (Schema::hasColumn('organizations', 'profile_image')) {
                $table->dropColumn('profile_image');
            }

            if (Schema::hasColumn('organizations', 'cover_image')) {
                $table->dropColumn('cover_image');
            }
        });
    }
};