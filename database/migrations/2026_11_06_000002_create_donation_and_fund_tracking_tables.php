<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_transactions', function (Blueprint $table) {
            $table->id('transaction_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('tabung_id');
            $table->string('transaction_reference')->unique();
            $table->unsignedInteger('slot_quantity');
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method')->default('Card');
            $table->string('payment_status')->default('Pending');
            $table->string('payment_reference')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('restrict');
            $table->foreign('tabung_id')->references('tabung_id')->on('tabungs')->onDelete('restrict');
        });

        Schema::create('donation_slots', function (Blueprint $table) {
            $table->id('slot_id');
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedInteger('slot_number');
            $table->decimal('slot_amount', 10, 2)->default(10.00);
            $table->timestamps();

            $table->unique(['transaction_id', 'slot_number']);
            $table->foreign('transaction_id')->references('transaction_id')->on('donation_transactions')->onDelete('restrict');
        });

        // New organization-based requests use organization_id. The old columns remain temporarily
        // so existing application code and historical records are not broken during transition.
        Schema::table('fund_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('organization_id')->nullable()->after('fund_request_id');
            $table->decimal('amount_approved', 12, 2)->nullable()->after('amount_requested');
            $table->text('rejection_reason')->nullable()->after('approval_status');
            $table->unsignedBigInteger('reviewed_by')->nullable()->after('rejection_reason');
            $table->dateTime('reviewed_at')->nullable()->after('reviewed_by');

            $table->foreign('organization_id')->references('organization_id')->on('organizations')->onDelete('restrict');
            $table->foreign('reviewed_by')->references('user_id')->on('users')->onDelete('set null');
        });

        // Link old requests to the organization profile associated with their existing user_id.
        DB::statement('UPDATE fund_requests SET organization_id = (SELECT organizations.organization_id FROM organizations WHERE organizations.user_id = fund_requests.user_id LIMIT 1) WHERE organization_id IS NULL');

        Schema::create('fund_request_invoices', function (Blueprint $table) {
            $table->id('invoice_id');
            $table->unsignedBigInteger('fund_request_id');
            $table->string('file_path');
            $table->string('original_filename')->nullable();
            $table->string('mime_type')->nullable();
            $table->dateTime('uploaded_at')->useCurrent();
            $table->timestamps();

            $table->foreign('fund_request_id')->references('fund_request_id')->on('fund_requests')->onDelete('restrict');
        });

        Schema::create('fund_allocations', function (Blueprint $table) {
            $table->id('allocation_id');
            $table->unsignedBigInteger('fund_request_id')->unique();
            $table->unsignedBigInteger('tabung_id');
            $table->decimal('allocated_amount', 12, 2);
            $table->dateTime('allocated_at')->useCurrent();
            $table->timestamps();

            $table->foreign('fund_request_id')->references('fund_request_id')->on('fund_requests')->onDelete('restrict');
            $table->foreign('tabung_id')->references('tabung_id')->on('tabungs')->onDelete('restrict');
        });

        Schema::create('fund_request_evidences', function (Blueprint $table) {
            $table->id('evidence_id');
            $table->unsignedBigInteger('fund_request_id');
            $table->string('file_path');
            $table->string('original_filename')->nullable();
            $table->string('mime_type')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->dateTime('uploaded_at')->useCurrent();
            $table->timestamps();

            $table->foreign('fund_request_id')->references('fund_request_id')->on('fund_requests')->onDelete('restrict');
            $table->foreign('uploaded_by')->references('user_id')->on('users')->onDelete('set null');
        });

        Schema::create('tabung_ledger_entries', function (Blueprint $table) {
            $table->id('ledger_id');
            $table->unsignedBigInteger('tabung_id');
            $table->string('entry_type'); // Credit or Debit
            $table->unsignedBigInteger('donation_transaction_id')->nullable();
            $table->unsignedBigInteger('allocation_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->text('description')->nullable();
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('tabung_id')->references('tabung_id')->on('tabungs')->onDelete('restrict');
            $table->foreign('donation_transaction_id')->references('transaction_id')->on('donation_transactions')->onDelete('restrict');
            $table->foreign('allocation_id')->references('allocation_id')->on('fund_allocations')->onDelete('restrict');
            $table->unique('donation_transaction_id');
            $table->unique('allocation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabung_ledger_entries');
        Schema::dropIfExists('fund_request_evidences');
        Schema::dropIfExists('fund_allocations');
        Schema::dropIfExists('fund_request_invoices');

        Schema::table('fund_requests', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropForeign(['organization_id']);
            $table->dropColumn(['organization_id', 'amount_approved', 'rejection_reason', 'reviewed_by', 'reviewed_at']);
        });

        Schema::dropIfExists('donation_slots');
        Schema::dropIfExists('donation_transactions');
    }
};
