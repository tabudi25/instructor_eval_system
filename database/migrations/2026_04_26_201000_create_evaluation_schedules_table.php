<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('school_year', 20)->nullable();
            $table->string('semester', 20);
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedTinyInteger('min_rating')->default(1);
            $table->unsignedTinyInteger('max_rating')->default(5);
            $table->boolean('is_active')->default(false);
            $table->timestamp('started_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['semester', 'school_year']);
            $table->index(['is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_schedules');
    }
};

