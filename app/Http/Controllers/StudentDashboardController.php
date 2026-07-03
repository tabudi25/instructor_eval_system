<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\StudentCurriculumSubjectsService;
use App\Models\Evaluation;
use App\Models\EvaluationSchedule;
use App\Models\Question;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Schema;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        StudentCurriculumSubjectsService::fillIfNoSubjectsAssigned($student);

        $evaluationStarted = SystemSetting::get('evaluation_started', false);
        $evaluationEndDate = SystemSetting::get('evaluation_end_date');
        $evaluationEnded = $evaluationEndDate ? now()->gt($evaluationEndDate->copy()->endOfDay()) : false;
        $activeCycleId = Schema::hasColumn('evaluations', 'cycle_id')
            ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id')
            : null;
        
        // Load student with subjects and their assigned teachers
        $student->load(['subjects.teacher', 'course']);

        // Get instructors assigned to the student's subjects
        $instructors = collect();
        $instructorSubjects = [];
        
        foreach ($student->subjects as $subject) {
            if ($subject->teacher) {
                $teacherId = $subject->teacher->id;
                
                // Add instructor if not already added
                if (!$instructors->contains('id', $teacherId)) {
                    $instructors->push($subject->teacher);
                }
                
                // Group subjects by instructor
                if (!isset($instructorSubjects[$teacherId])) {
                    $instructorSubjects[$teacherId] = [];
                }
                $instructorSubjects[$teacherId][] = $subject;
            }
        }
        
        // If no instructors from subjects, fall back to course teachers
        if ($instructors->isEmpty() && $student->course_id) {
            $courseTeachers = User::where('role', 'teacher')
                ->where('course_id', $student->course_id)
                ->orderBy('name')
                ->get();
            
            foreach ($courseTeachers as $teacher) {
                $instructors->push($teacher);
                // For course-based teachers, show course as the "subject"
                $instructorSubjects[$teacher->id] = [];
            }
        }
        
        // Sort instructors by name
        $instructors = $instructors->sortBy('name')->values();

        // Show active questions that are either approved or submitted by Guidance.
        // This keeps older forwarded questions visible even if approved flag wasn't backfilled.
        $questions = Question::where('active', true)
            ->where(function ($query) {
                $query->where('approved', true)
                    ->orWhere('submitted_by_role', 'guidance');
            })
            ->orderBy('id')
            ->get();

        // Get existing evaluations for these instructors
        $evaluations = Evaluation::where('student_id', $student->id)
            ->whereIn('teacher_id', $instructors->pluck('id'))
            ->when($activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->get()
            ->keyBy('teacher_id');

        // Calculate statistics
        $totalInstructors = $instructors->count();
        $completedCount = $evaluations->filter(fn ($e) => $e->isLockedForStudent())->count();
        $completionRate = $totalInstructors > 0 ? ($completedCount / $totalInstructors) * 100 : 0;

        $hasPendingEvaluations = $instructors->contains(function ($instructor) use ($evaluations) {
            $e = $evaluations->get($instructor->id);

            return !$e || !$e->isLockedForStudent();
        });

        return view('student.dashboard', compact(
            'student', 
            'instructors',
            'instructorSubjects',
            'questions',
            'evaluations',
            'totalInstructors',
            'completedCount',
            'completionRate',
            'hasPendingEvaluations',
            'evaluationStarted',
            'evaluationEnded'
        ));
    }
}


