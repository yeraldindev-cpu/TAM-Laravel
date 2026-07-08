<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('password_resets')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE password_resets MODIFY token VARCHAR(255) NOT NULL');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('password_resets')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE password_resets MODIFY token VARCHAR(6) NOT NULL');
        }
    }
};
