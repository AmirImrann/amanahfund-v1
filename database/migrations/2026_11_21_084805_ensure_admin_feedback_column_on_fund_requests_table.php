
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('fund_requests', 'admin_feedback')) {
            Schema::table('fund_requests', function (Blueprint $table) {
                $table->text('admin_feedback')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fund_requests', 'admin_feedback')) {
            Schema::table('fund_requests', function (Blueprint $table) {
                $table->dropColumn('admin_feedback');
            });
        }
    }
};
