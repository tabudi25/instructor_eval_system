<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (!Schema::hasColumn('evaluations', 'cycle_id')) {
                $table->unsignedBigInteger('cycle_id')->nullable()->after('subject_id');
                $table->index('cycle_id');
            }
        });

        if (Schema::hasTable('evaluation_schedules') && Schema::hasColumn('evaluations', 'cycle_id')) {
            $activeCycleId = DB::table('evaluation_schedules')
                ->where('is_active', true)
                ->orderByDesc('id')
                ->value('id');

            if ($activeCycleId) {
                DB::table('evaluations')
                    ->whereNull('cycle_id')
                    ->update(['cycle_id' => $activeCycleId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (Schema::hasColumn('evaluations', 'cycle_id')) {
                $table->dropIndex(['cycle_id']);
                $table->dropColumn('cycle_id');
            }
        });
    }
};

