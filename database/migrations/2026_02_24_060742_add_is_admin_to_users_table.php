<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Legacy migration: admin access now uses the `role` column.
     * The unused `is_admin` column is no longer created.
     */
    public function up(): void
    {
        // Intentionally left blank; see 2026_02_24_061932_add_role_to_users_table.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nothing to roll back.
    }
};
