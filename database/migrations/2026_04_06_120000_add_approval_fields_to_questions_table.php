<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            if (!Schema::hasColumn('questions', 'approved')) {
                $table->boolean('approved')->default(false)->after('active');
            }
            if (!Schema::hasColumn('questions', 'submitted_by_role')) {
                $table->string('submitted_by_role')->nullable()->after('approved');
            }
            if (!Schema::hasColumn('questions', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('submitted_by_role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('approved_by');
            $table->dropColumn(['approved', 'submitted_by_role']);
        });
    }
};

