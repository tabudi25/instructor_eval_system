<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update all users with 'hr' role to 'guidance'
        DB::table('users')
            ->where('role', 'hr')
            ->update(['role' => 'guidance']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'guidance' role back to 'hr'
        DB::table('users')
            ->where('role', 'guidance')
            ->update(['role' => 'hr']);
    }
};
