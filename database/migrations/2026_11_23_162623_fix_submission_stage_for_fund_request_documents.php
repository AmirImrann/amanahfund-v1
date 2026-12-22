
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('fund_request_invoices', 'submission_stage')) {
            Schema::table('fund_request_invoices', function (Blueprint $table) {
                $table->string('submission_stage', 50)
                    ->default('Initial Submission');
            });
        }

        if (!Schema::hasColumn('fund_request_evidences', 'submission_stage')) {
            Schema::table('fund_request_evidences', function (Blueprint $table) {
                $table->string('submission_stage', 50)
                    ->default('Initial Submission');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('fund_request_invoices', 'submission_stage')) {
            Schema::table('fund_request_invoices', function (Blueprint $table) {
                $table->dropColumn('submission_stage');
            });
        }

        if (Schema::hasColumn('fund_request_evidences', 'submission_stage')) {
            Schema::table('fund_request_evidences', function (Blueprint $table) {
                $table->dropColumn('submission_stage');
            });
        }
    }
};
