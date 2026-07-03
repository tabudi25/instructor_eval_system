<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::set('evaluation_start_date', null, 'date', 'Evaluation period start date');
        SystemSetting::set('evaluation_end_date', null, 'date', 'Evaluation period end date');
        SystemSetting::set('min_rating', 1, 'integer', 'Minimum rating value (1-10)');
        SystemSetting::set('max_rating', 5, 'integer', 'Maximum rating value (1-10)');
        SystemSetting::set('anonymous_evaluation', false, 'boolean', 'Enable anonymous evaluations');
        SystemSetting::set('auto_close_evaluations', false, 'boolean', 'Auto-close evaluations after deadline');
    }
}
