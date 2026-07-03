<?php

namespace App\Services;

use App\Models\Subject;
use App\Models\User;

/**
 * Aligns a student's enrolled subjects with department curriculum (subjects table).
 */
class StudentCurriculumSubjectsService
{
    /**
     * Replace pivot with all subjects for the student's course and year level (both semesters).
     *
     * @return bool True if sync ran and curriculum rows existed; false if skipped or nothing to assign.
     */
    public static function syncFromCurriculum(User $student): bool
    {
        if ($student->role !== 'student') {
            return false;
        }

        if (empty($student->course_id) || empty($student->year_level)) {
            return false;
        }

        $yearLevel = (int) $student->year_level;
        if ($yearLevel < 1 || $yearLevel > 4) {
            return false;
        }

        $subjects = Subject::query()
            ->where('course_id', (int) $student->course_id)
            ->where('year_level', $yearLevel)
            ->orderBy('semester')
            ->orderBy('code')
            ->get(['id', 'semester']);

        if ($subjects->isEmpty()) {
            return false;
        }

        $subjectData = [];
        foreach ($subjects as $subject) {
            $semester = $subject->semester ?: '1st Semester';
            $subjectData[$subject->id] = ['semester' => $semester];
        }

        $student->subjects()->sync($subjectData);

        return true;
    }

    /**
     * If the student has no subjects yet but has course/year and curriculum exists, sync once.
     * Avoids overwriting Dean/custom assignments when the student already has rows.
     */
    public static function fillIfNoSubjectsAssigned(User $student): bool
    {
        if ($student->role !== 'student') {
            return false;
        }

        if ($student->subjects()->exists()) {
            return false;
        }

        return self::syncFromCurriculum($student);
    }
}
