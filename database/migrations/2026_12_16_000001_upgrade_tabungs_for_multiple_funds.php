
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Check whether an index already exists.
     */
    private function indexExists(string $table, string $index): bool
    {
        $result = DB::selectOne(
            'SELECT COUNT(*) AS total
             FROM information_schema.statistics
             WHERE table_schema = DATABASE()
             AND table_name = ?
             AND index_name = ?',
            [$table, $index]
        );

        return (int) $result->total > 0;
    }

    /**
     * Check whether a foreign key already exists.
     */
    private function foreignKeyExists(
        string $table,
        string $foreignKey
    ): bool {
        $result = DB::selectOne(
            'SELECT COUNT(*) AS total
             FROM information_schema.table_constraints
             WHERE constraint_schema = DATABASE()
             AND table_name = ?
             AND constraint_name = ?
             AND constraint_type = ?',
            [$table, $foreignKey, 'FOREIGN KEY']
        );

        return (int) $result->total > 0;
    }

    public function up(): void
    {
        /*
         * 1. Add missing Tabung columns only.
         * Existing columns and balances are preserved.
         */
        if (!Schema::hasColumn('tabungs', 'tabung_name')) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->string('tabung_name')
                    ->default('General Fund');
            });
        }

        if (!Schema::hasColumn('tabungs', 'description')) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (!Schema::hasColumn('tabungs', 'target_amount')) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->decimal('target_amount', 12, 2)->nullable();
            });
        }

        if (!Schema::hasColumn('tabungs', 'status')) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->string('status')->default('Active');
            });
        }

        if (!Schema::hasColumn('tabungs', 'closed_at')) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->timestamp('closed_at')->nullable();
            });
        }

        if (!Schema::hasColumn('tabungs', 'closed_by')) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->unsignedBigInteger('closed_by')->nullable();
            });
        }

        /*
 * 2. Add a normal index before removing the unique index.
 */
if (!$this->indexExists(
    'tabungs',
    'tabungs_organization_id_index'
)) {
    Schema::table('tabungs', function (Blueprint $table) {
        $table->index(
            'organization_id',
            'tabungs_organization_id_index'
        );
    });
}

/*
 * 3. Remove the old unique restriction.
 */
if ($this->indexExists(
    'tabungs',
    'tabungs_organization_id_unique'
)) {
    Schema::table('tabungs', function (Blueprint $table) {
        $table->dropUnique(
            'tabungs_organization_id_unique'
        );
    });
}

        /*
         * 3. Add the closed_by foreign key if missing.
         */
        if (
            Schema::hasColumn('tabungs', 'closed_by') &&
            !$this->foreignKeyExists(
                'tabungs',
                'tabungs_closed_by_foreign'
            )
        ) {
            Schema::table('tabungs', function (Blueprint $table) {
                $table->foreign('closed_by')
                    ->references('user_id')
                    ->on('users')
                    ->nullOnDelete();
            });
        }

        /*
         * 4. Add tabung_id to fund requests if missing.
         */
        if (!Schema::hasColumn('fund_requests', 'tabung_id')) {
            Schema::table('fund_requests', function (Blueprint $table) {
                $table->unsignedBigInteger('tabung_id')->nullable();
            });
        }

        /*
         * 5. Link existing fund requests to their
         * organisation's existing Tabung.
         *
         * Requests without an organisation remain NULL.
         */
        DB::statement("
            UPDATE fund_requests AS fr
            INNER JOIN tabungs AS t
                ON t.organization_id = fr.organization_id
            SET fr.tabung_id = t.tabung_id
            WHERE fr.tabung_id IS NULL
              AND fr.organization_id IS NOT NULL
        ");

        /*
         * 6. Add the Tabung foreign key if missing.
         */
        if (
            Schema::hasColumn('fund_requests', 'tabung_id') &&
            !$this->foreignKeyExists(
                'fund_requests',
                'fund_requests_tabung_id_foreign'
            )
        ) {
            Schema::table('fund_requests', function (Blueprint $table) {
                $table->foreign('tabung_id')
                    ->references('tabung_id')
                    ->on('tabungs')
                    ->restrictOnDelete();
            });
        }

        /*
         * 7. Add the composite index if missing.
         */
        if (!$this->indexExists(
            'fund_requests',
            'fund_requests_organization_id_tabung_id_index'
        )) {
            Schema::table('fund_requests', function (Blueprint $table) {
                $table->index([
                    'organization_id',
                    'tabung_id'
                ], 'fund_requests_organization_id_tabung_id_index');
            });
        }
    }

    public function down(): void
    {
        throw new RuntimeException(
            'This migration must not be rolled back automatically because it modifies existing Tabung and fund request relationships.'
        );
    }
};
