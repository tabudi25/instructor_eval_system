<?php

namespace App\Support;

use App\Models\Evaluation;
use Illuminate\Support\Facades\DB;

/**
 * Aggregated evaluation metrics without exposing individual student identity.
 */
class EvaluationReporting
{
    public static function anonymousStudentLabel(): string
    {
        return 'Anonymous student';
    }

    public static function yearLevelLabel(int $yearLevel): string
    {
        if ($yearLevel < 1 || $yearLevel > 4) {
            return 'Year not set';
        }

        $suffix = match ($yearLevel) {
            1 => 'st',
            2 => 'nd',
            3 => 'rd',
            default => 'th',
        };

        return $yearLevel . $suffix . ' Year';
    }

    /**
     * Distinct students who submitted at least one evaluation, grouped by teacher course (department) and student year level.
     *
     * @return list<array{course_id:int|null,course_code:string,course_name:string,year_level:int,year_level_label:string,distinct_student_evaluators:int,submitted_evaluation_count:int}>
     */
    public static function participationByCourseAndYearLevel(): array
    {
        $rows = Evaluation::query()
            ->where('evaluations.submitted', true)
            ->join('users as students', 'students.id', '=', 'evaluations.student_id')
            ->join('users as teachers', 'teachers.id', '=', 'evaluations.teacher_id')
            ->leftJoin('courses', 'courses.id', '=', 'teachers.course_id')
            ->where('students.role', 'student')
            ->whereNotNull('teachers.course_id')
            ->select(
                'courses.id as course_id',
                'courses.code as course_code',
                'courses.name as course_name',
                DB::raw('COALESCE(students.year_level, 0) as year_level'),
                DB::raw('COUNT(DISTINCT evaluations.student_id) as distinct_student_evaluators'),
                DB::raw('COUNT(evaluations.id) as submitted_evaluation_count')
            )
            ->groupBy('courses.id', 'courses.code', 'courses.name', DB::raw('COALESCE(students.year_level, 0)'))
            ->orderBy('courses.code')
            ->orderBy('year_level')
            ->get();

        return $rows->map(function ($r) {
            $yl = (int) $r->year_level;

            return [
                'course_id' => $r->course_id ? (int) $r->course_id : null,
                'course_code' => (string) ($r->course_code ?? ''),
                'course_name' => (string) ($r->course_name ?? ''),
                'year_level' => $yl,
                'year_level_label' => self::yearLevelLabel($yl),
                'distinct_student_evaluators' => (int) $r->distinct_student_evaluators,
                'submitted_evaluation_count' => (int) $r->submitted_evaluation_count,
            ];
        })->values()->all();
    }

    /**
     * @return list<array{year_level:int,year_level_label:string,distinct_student_evaluators:int,submitted_evaluation_count:int}>
     */
    /**
     * Distinct students and submission counts for evaluations of a single teacher (privacy-safe aggregates for teacher dashboard).
     *
     * @return list<array{year_level:int,year_level_label:string,distinct_student_evaluators:int,submitted_evaluation_count:int}>
     */
    public static function participationByYearLevelForEvaluationsOfTeacher(int $teacherId): array
    {
        $rows = Evaluation::query()
            ->where('evaluations.submitted', true)
            ->where('evaluations.teacher_id', $teacherId)
            ->join('users as students', 'students.id', '=', 'evaluations.student_id')
            ->where('students.role', 'student')
            ->select(
                DB::raw('COALESCE(students.year_level, 0) as year_level'),
                DB::raw('COUNT(DISTINCT evaluations.student_id) as distinct_student_evaluators'),
                DB::raw('COUNT(evaluations.id) as submitted_evaluation_count')
            )
            ->groupBy(DB::raw('COALESCE(students.year_level, 0)'))
            ->orderBy('year_level')
            ->get();

        return $rows->map(function ($r) {
            $yl = (int) $r->year_level;

            return [
                'year_level' => $yl,
                'year_level_label' => self::yearLevelLabel($yl),
                'distinct_student_evaluators' => (int) $r->distinct_student_evaluators,
                'submitted_evaluation_count' => (int) $r->submitted_evaluation_count,
            ];
        })->values()->all();
    }

    public static function participationByYearLevelForTeacherCourse(int $courseId): array
    {
        $rows = Evaluation::query()
            ->where('evaluations.submitted', true)
            ->join('users as students', 'students.id', '=', 'evaluations.student_id')
            ->join('users as teachers', 'teachers.id', '=', 'evaluations.teacher_id')
            ->where('teachers.course_id', $courseId)
            ->where('students.role', 'student')
            ->select(
                DB::raw('COALESCE(students.year_level, 0) as year_level'),
                DB::raw('COUNT(DISTINCT evaluations.student_id) as distinct_student_evaluators'),
                DB::raw('COUNT(evaluations.id) as submitted_evaluation_count')
            )
            ->groupBy(DB::raw('COALESCE(students.year_level, 0)'))
            ->orderBy('year_level')
            ->get();

        return $rows->map(function ($r) {
            $yl = (int) $r->year_level;

            return [
                'year_level' => $yl,
                'year_level_label' => self::yearLevelLabel($yl),
                'distinct_student_evaluators' => (int) $r->distinct_student_evaluators,
                'submitted_evaluation_count' => (int) $r->submitted_evaluation_count,
            ];
        })->values()->all();
    }

    /**
     * Teachers with no course_id (uncategorized): participation by student year level only.
     *
     * @return list<array{year_level:int,year_level_label:string,distinct_student_evaluators:int,submitted_evaluation_count:int}>
     */
    public static function participationByYearLevelUncategorizedTeachers(): array
    {
        $rows = Evaluation::query()
            ->where('evaluations.submitted', true)
            ->join('users as students', 'students.id', '=', 'evaluations.student_id')
            ->join('users as teachers', 'teachers.id', '=', 'evaluations.teacher_id')
            ->whereNull('teachers.course_id')
            ->where('students.role', 'student')
            ->select(
                DB::raw('COALESCE(students.year_level, 0) as year_level'),
                DB::raw('COUNT(DISTINCT evaluations.student_id) as distinct_student_evaluators'),
                DB::raw('COUNT(evaluations.id) as submitted_evaluation_count')
            )
            ->groupBy(DB::raw('COALESCE(students.year_level, 0)'))
            ->orderBy('year_level')
            ->get();

        return $rows->map(function ($r) {
            $yl = (int) $r->year_level;

            return [
                'year_level' => $yl,
                'year_level_label' => self::yearLevelLabel($yl),
                'distinct_student_evaluators' => (int) $r->distinct_student_evaluators,
                'submitted_evaluation_count' => (int) $r->submitted_evaluation_count,
            ];
        })->values()->all();
    }
}
