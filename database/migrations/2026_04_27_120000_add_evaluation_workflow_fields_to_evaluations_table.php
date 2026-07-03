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
            if (!Schema::hasColumn('evaluations', 'evaluation_status')) {
                $table->string('evaluation_status', 32)->default('draft')->after('submitted');
            }
            if (!Schema::hasColumn('evaluations', 'forwarded_to_admin')) {
                $table->boolean('forwarded_to_admin')->default(false)->after('evaluation_status');
            }
            if (!Schema::hasColumn('evaluations', 'forwarded_to_dean')) {
                $table->boolean('forwarded_to_dean')->default(false)->after('forwarded_to_admin');
            }
            if (!Schema::hasColumn('evaluations', 'forwarded_to_teacher')) {
                $table->boolean('forwarded_to_teacher')->default(false)->after('forwarded_to_dean');
            }
        });

        // Legacy rows: treat as already in the pipeline so Admin/Dean views stay populated.
        DB::table('evaluations')->where('submitted', true)->update([
            'evaluation_status' => 'submitted',
            'forwarded_to_admin' => true,
            'forwarded_to_dean' => true,
        ]);

        DB::table('evaluations')->where('sent_to_teacher', true)->update([
            'forwarded_to_teacher' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            foreach (['forwarded_to_teacher', 'forwarded_to_dean', 'forwarded_to_admin', 'evaluation_status'] as $col) {
                if (Schema::hasColumn('evaluations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
