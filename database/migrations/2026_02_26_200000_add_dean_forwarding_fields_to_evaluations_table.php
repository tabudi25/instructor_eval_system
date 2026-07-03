<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (!Schema::hasColumn('evaluations', 'sent_to_teacher')) {
                $table->boolean('sent_to_teacher')->default(false)->after('submitted');
            }
            if (!Schema::hasColumn('evaluations', 'sent_at')) {
                $table->timestamp('sent_at')->nullable()->after('sent_to_teacher');
            }
            if (!Schema::hasColumn('evaluations', 'sent_by_dean_id')) {
                $table->foreignId('sent_by_dean_id')->nullable()->after('sent_at')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (Schema::hasColumn('evaluations', 'sent_by_dean_id')) {
                try {
                    $table->dropForeign(['sent_by_dean_id']);
                } catch (\Exception $e) {
                    // ignore if missing
                }
                $table->dropColumn('sent_by_dean_id');
            }
            if (Schema::hasColumn('evaluations', 'sent_at')) {
                $table->dropColumn('sent_at');
            }
            if (Schema::hasColumn('evaluations', 'sent_to_teacher')) {
                $table->dropColumn('sent_to_teacher');
            }
        });
    }
};

