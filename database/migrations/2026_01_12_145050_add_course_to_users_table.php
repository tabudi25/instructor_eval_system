<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if column doesn't exist first
            if (!Schema::hasColumn('users', 'course_id')) {
                $table->foreignId('course_id')->nullable()->after('role');
            }
        });
        
        // Add foreign key constraint separately if courses table exists
        if (Schema::hasTable('courses')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop foreign key if it exists
            if (Schema::hasColumn('users', 'course_id')) {
                try {
                    $table->dropForeign(['course_id']);
                } catch (\Exception $e) {
                    // Foreign key doesn't exist, continue
                }
                $table->dropColumn('course_id');
            }
        });
    }
};
