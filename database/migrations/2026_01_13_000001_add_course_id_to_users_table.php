<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only add column if it doesn't exist
        if (!Schema::hasColumn('users', 'course_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('course_id')->nullable()->after('role');
            });
        }
        
        // Add foreign key constraint if courses table exists
        if (Schema::hasTable('courses') && Schema::hasColumn('users', 'course_id')) {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->foreign('course_id')->references('id')->on('courses')->onDelete('set null');
                });
            } catch (\Exception $e) {
                // Foreign key might already exist, ignore
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'course_id')) {
            Schema::table('users', function (Blueprint $table) {
                try {
                    $table->dropForeign(['course_id']);
                } catch (\Exception $e) {
                    // Foreign key doesn't exist, continue
                }
                $table->dropColumn('course_id');
            });
        }
    }
};
