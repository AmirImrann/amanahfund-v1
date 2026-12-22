
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_applications', function (Blueprint $table) {
            $table->id('application_id');

            // Applicant login information
            $table->string('applicant_name');
            $table->string('email')->unique();
            $table->string('password');

            // Organization information
            $table->string('organization_name');
            $table->string('registration_no')->unique();
            $table->string('organization_type')->nullable();
            $table->text('address')->nullable();
            $table->string('contact_no')->nullable();
            $table->text('description')->nullable();

            // Supporting documents
            $table->string('registration_document_path')->nullable();
            $table->string('supporting_document_path')->nullable();

            // Application workflow
            $table->string('status')->default('Pending');
            $table->text('rejection_reason')->nullable();
            $table->text('admin_feedback')->nullable();

            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->unsignedInteger('resubmission_count')->default(0);

            // Created organization after approval
            $table->unsignedBigInteger('organization_id')->nullable();

            $table->timestamps();

            $table->foreign('reviewed_by')
                ->references('user_id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('organization_id')
                ->references('organization_id')
                ->on('organizations')
                ->nullOnDelete();

            $table->index('status');
            $table->index('submitted_at');
        });

        Schema::create('organization_application_histories', function (Blueprint $table) {
            $table->id('history_id');

            $table->unsignedBigInteger('application_id');

            $table->string('action');
            $table->string('previous_status')->nullable();
            $table->string('new_status')->nullable();

            $table->text('remarks')->nullable();

            $table->unsignedBigInteger('performed_by')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

            $table->foreign('application_id')
                ->references('application_id')
                ->on('organization_applications')
                ->cascadeOnDelete();

            $table->foreign('performed_by')
                ->references('user_id')
                ->on('users')
                ->nullOnDelete();

            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_application_histories');
        Schema::dropIfExists('organization_applications');
    }
};
