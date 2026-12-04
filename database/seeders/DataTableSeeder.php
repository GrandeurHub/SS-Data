<?php

namespace Database\Seeders;

use App\Models\DataTable;
use Illuminate\Database\Seeder;

class DataTableSeeder extends Seeder
{
    /**
     * Loads "Available Data Tables on Rice Statistics.xlsx" (saved as data/data_tables.json).
     * Safe to run more than once: nothing is added when the table already has rows,
     * so edits made by an administrator are never overwritten.
     */
    public function run(): void
    {
        if (DataTable::withTrashed()->exists()) {
            return;
        }

        $rows = json_decode((string) file_get_contents(__DIR__.'/data/data_tables.json'), true) ?: [];

        foreach ($rows as $row) {
            DataTable::create($row);
        }
    }
}
