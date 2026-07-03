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
        Schema::table('subjects', function (Blueprint $table) {
            $table->unsignedBigInteger('course_id')->nullable()->after('name');
            $table->integer('year_level')->nullable()->after('course_id')->comment('1 = 1st Year, 2 = 2nd Year, 3 = 3rd Year, 4 = 4th Year');
            $table->string('semester')->nullable()->after('year_level')->comment('1st Semester, 2nd Semester, Summer');
            $table->text('description')->nullable()->after('semester');
            
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->index(['course_id', 'year_level', 'semester']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['course_id']);
            $table->dropIndex(['course_id', 'year_level', 'semester']);
            $table->dropColumn(['course_id', 'year_level', 'semester', 'description']);
        });
    }
};
