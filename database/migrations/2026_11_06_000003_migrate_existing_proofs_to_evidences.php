<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('proofs') || !Schema::hasTable('fund_request_evidences')) {
            return;
        }

        DB::table('proofs')->orderBy('proof_id')->get()->each(function ($proof) {
            $request = DB::table('fund_requests')
                ->where('fund_request_id', $proof->fund_request_id)
                ->first();

            DB::table('fund_request_evidences')->insert([
                'fund_request_id' => $proof->fund_request_id,
                'file_path' => $proof->image_proof,
                'original_filename' => basename($proof->image_proof),
                'mime_type' => null,
                'description' => $proof->description,
                'uploaded_by' => $request->user_id ?? null,
                'uploaded_at' => $proof->uploaded_at ?? $proof->created_at ?? now(),
                'created_at' => $proof->created_at ?? now(),
                'updated_at' => $proof->updated_at ?? now(),
            ]);
        });
    }

    public function down(): void
    {
        // Keep migrated evidence records on rollback because the original proofs table
        // remains intact and deleting evidence could remove newer records as well.
    }
};
