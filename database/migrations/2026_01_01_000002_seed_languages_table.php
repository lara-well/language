<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Insert the reference languages. Existing rows are left untouched, so the migration is idempotent.
     */
    public function up(): void
    {
        /** @var list<array{id: string, name: string, native_name: string, direction: string}> $rows */
        $rows = require __DIR__.'/../../data/languages.php';
        $now = now();

        DB::table('languages')->insertOrIgnore(array_map(
            static fn (array $row): array => [...$row, 'created_at' => $now, 'updated_at' => $now],
            $rows,
        ));
    }

    public function down(): void
    {
        // Reference data is removed together with the table.
    }
};
