<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'code' => 'BSIT',
                'name' => 'BS Information Technology',
                'description' => 'Bachelor of Science in Information Technology program focusing on software development, networking, and system administration.',
            ],
            [
                'code' => 'BSCRIM',
                'name' => 'BS Criminology',
                'description' => 'Bachelor of Science in Criminology program focusing on criminal justice, law enforcement, and forensic science.',
            ],
            [
                'code' => 'BSBA',
                'name' => 'BS Business Administration',
                'description' => 'Bachelor of Science in Business Administration program focusing on business management, finance, and entrepreneurship.',
            ],
            [
                'code' => 'BSED',
                'name' => 'BS Education',
                'description' => 'Bachelor of Science in Education program focusing on teaching methodologies and educational development.',
            ],
            [
                'code' => 'CHTM',
                'name' => 'CHTM (Bachelor of Science in Hospitality and Tourism Management)',
                'description' => 'Bachelor of Science in Hospitality and Tourism Management program focusing on hotel management, tourism, and hospitality services.',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
