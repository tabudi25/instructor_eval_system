<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Question;
use App\Models\User;
use App\Models\SystemSetting;
use App\Models\EvaluationSchedule;
use App\Services\StudentCurriculumSubjectsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class EvaluationController extends Controller
{
    private function ensureEvaluationWindowOpen()
    {
        $evaluationStarted = SystemSetting::get('evaluation_started', false);
        $end = SystemSetting::get('evaluation_end_date');

        // Use admin "Start Evaluation" as the actual gate.
        // Start date is used only for timer calculation/display.
        $end = $end ? $end->copy()->endOfDay() : null;

        $now = now();

        if (!$evaluationStarted) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Evaluation hasn’t started yet.');
        }

        if ($end && $now->gt($end)) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Evaluation period has ended.');
        }

        return null;
    }

    public function showForm(User $teacher)
    {
        $windowClose = $this->ensureEvaluationWindowOpen();
        if ($windowClose) {
            return $windowClose;
        }

        $student = Auth::user();

        StudentCurriculumSubjectsService::fillIfNoSubjectsAssigned($student);

        // Verify that the teacher belongs to the student's course
        // Students can ONLY evaluate teachers from their own course
        if (!$student->course_id) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You must be assigned to a course to evaluate teachers.');
        }

        if ($teacher->role !== 'teacher') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Invalid teacher selected.');
        }

        if ($teacher->course_id !== $student->course_id) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You can only evaluate teachers from your course.');
        }

        $questions = Question::where('active', true)
            ->where(function ($query) {
                $query->where('approved', true)
                    ->orWhere('submitted_by_role', 'guidance');
            })
            ->get();

        $existing = Evaluation::where('student_id', $student->id)
            ->where('teacher_id', $teacher->id)
            ->first();

        $evaluationLocked = $existing && $existing->isLockedForStudent();

        return view('evaluate', [
            'teacher' => $teacher,
            'questions' => $questions,
            'evaluation' => $existing,
            'evaluationLocked' => $evaluationLocked,
        ]);
    }

    public function submit(Request $request, User $teacher)
    {
        $windowClose = $this->ensureEvaluationWindowOpen();
        if ($windowClose) {
            return $windowClose;
        }

        $student = Auth::user();

        StudentCurriculumSubjectsService::fillIfNoSubjectsAssigned($student);

        // Verify that the teacher belongs to the student's course
        // Students can ONLY evaluate teachers from their own course
        if (!$student->course_id) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You must be assigned to a course to evaluate teachers.');
        }

        if ($teacher->role !== 'teacher') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Invalid teacher selected.');
        }

        if ($teacher->course_id !== $student->course_id) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You can only evaluate teachers from your course.');
        }

        $questions = Question::where('active', true)
            ->where(function ($query) {
                $query->where('approved', true)
                    ->orWhere('submitted_by_role', 'guidance');
            })
            ->get();

        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn
            ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id')
            : null;
        if ($hasCycleColumn && !$activeCycleId) {
            return redirect()->route('student.dashboard')
                ->with('error', 'No active evaluation cycle found. Please contact the administrator.');
        }

        $existing = Evaluation::where('student_id', $student->id)
            ->where('teacher_id', $teacher->id)
            ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->first();

        if ($existing && $existing->isLockedForStudent()) {
            return redirect()->route('student.dashboard')
                ->with('error', 'This evaluation was already submitted and cannot be changed.');
        }

        $data = $request->validate([
            'answers' => ['array'],
            'comments' => ['nullable', 'string'],
        ]);

        $identity = [
            'student_id' => $student->id,
            'teacher_id' => $teacher->id,
        ];
        if ($hasCycleColumn && $activeCycleId) {
            $identity['cycle_id'] = $activeCycleId;
        }

        Evaluation::updateOrCreate(
            $identity,
            [
                'answers' => $data['answers'] ?? [],
                'comments' => $data['comments'] ?? null,
                'submitted' => true,
                'evaluation_status' => 'submitted',
            ]
        );

        // New submissions reopen the approval/forwarding pipeline.
        SystemSetting::set('evaluation_results_forwarded_to_admin', false, 'boolean', 'Guidance has forwarded evaluation results to admin');
        SystemSetting::set('evaluation_results_forwarded_to_deans', false, 'boolean', 'Admin has forwarded evaluation results to deans');

        return redirect()->route('student.dashboard')
            ->with('status', 'Evaluation submitted successfully.');
    }

    public function submitBulk(Request $request)
    {
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn
            ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id')
            : null;
        if ($hasCycleColumn && !$activeCycleId) {
            return redirect()->route('student.dashboard')
                ->with('error', 'No active evaluation cycle found. Please contact the administrator.');
        }
        $windowClose = $this->ensureEvaluationWindowOpen();
        if ($windowClose) {
            return $windowClose;
        }

        $student = Auth::user();

        StudentCurriculumSubjectsService::fillIfNoSubjectsAssigned($student);

        if (!$student->course_id) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You must be assigned to a course to evaluate instructors.');
        }

        // Load student with subjects to get assigned instructors
        $student->load(['subjects.teacher', 'course']);
        
        // Get valid instructor IDs from student's subjects
        $validInstructorIds = [];
        foreach ($student->subjects as $subject) {
            if ($subject->teacher) {
                $validInstructorIds[] = $subject->teacher->id;
            }
        }
        
        // If no instructors from subjects, allow course teachers
        if (empty($validInstructorIds) && $student->course_id) {
            $courseTeachers = User::where('role', 'teacher')
                ->where('course_id', $student->course_id)
                ->pluck('id')
                ->toArray();
            $validInstructorIds = array_merge($validInstructorIds, $courseTeachers);
        }
        
        $validInstructorIds = array_unique($validInstructorIds);

        // Validate the request
        $data = $request->validate([
            'evaluations' => ['required', 'array'],
            'evaluations.*.answers' => ['required', 'array'],
            'evaluations.*.comments' => ['nullable', 'string'],
        ]);

        $questions = Question::where('active', true)
            ->where(function ($query) {
                $query->where('approved', true)
                    ->orWhere('submitted_by_role', 'guidance');
            })
            ->pluck('id')
            ->toArray();
        $submittedCount = 0;
        $errors = [];

        // Process each evaluation
        foreach ($data['evaluations'] as $instructorId => $evaluationData) {
            // Verify instructor is valid
            if (!in_array($instructorId, $validInstructorIds)) {
                $errors[] = "Invalid instructor ID: {$instructorId}";
                continue;
            }

            // Verify instructor exists and is a teacher
            $instructor = User::find($instructorId);
            if (!$instructor || $instructor->role !== 'teacher') {
                $errors[] = "Invalid instructor: {$instructorId}";
                continue;
            }

            // Validate answers contain only valid question IDs
            $answers = [];
            foreach ($evaluationData['answers'] as $questionId => $rating) {
                if (in_array($questionId, $questions) && $rating >= 1 && $rating <= 5) {
                    $answers[$questionId] = (int)$rating;
                }
            }

            $existingEval = Evaluation::where('student_id', $student->id)
                ->where('teacher_id', $instructorId)
                ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                    $query->where('cycle_id', $activeCycleId);
                })
                ->first();

            if ($existingEval && $existingEval->isLockedForStudent()) {
                continue;
            }

            // Only save if there are valid answers
            if (!empty($answers)) {
                $identity = [
                    'student_id' => $student->id,
                    'teacher_id' => $instructorId,
                ];
                if ($hasCycleColumn && $activeCycleId) {
                    $identity['cycle_id'] = $activeCycleId;
                }
                Evaluation::updateOrCreate(
                    $identity,
                    [
                        'answers' => $answers,
                        'comments' => $evaluationData['comments'] ?? null,
                        'submitted' => true,
                        'evaluation_status' => 'submitted',
                    ]
                );
                $submittedCount++;
            }
        }

        if ($submittedCount > 0) {
            // New submissions reopen the approval/forwarding pipeline.
            SystemSetting::set('evaluation_results_forwarded_to_admin', false, 'boolean', 'Guidance has forwarded evaluation results to admin');
            SystemSetting::set('evaluation_results_forwarded_to_deans', false, 'boolean', 'Admin has forwarded evaluation results to deans');
        }

        if (!empty($errors)) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Some evaluations could not be submitted. ' . implode(', ', $errors));
        }

        $message = $submittedCount > 0 
            ? "Successfully submitted {$submittedCount} evaluation(s)." 
            : "No valid evaluations to submit.";

        return redirect()->route('student.dashboard')
            ->with('status', $message);
    }

    /**
     * Anonymous written comments for one instructor (admin course evaluation modal).
     */
    public function getComments(Request $request, $instructorId)
    {
        $user = Auth::user();
        if (! $user || $user->role !== 'admin') {
            abort(403);
        }

        if (! SystemSetting::get('evaluation_results_forwarded_to_admin', false)) {
            return response()->json(['error' => 'Results are not yet forwarded by Guidance to Admin.'], 403);
        }

        $id = (int) $instructorId;
        if ($id <= 0) {
            return response()->json([]);
        }

        $instructor = User::find($id);
        if (! $instructor || ! in_array($instructor->role, ['teacher', 'dean'], true)) {
            return response()->json([]);
        }

        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn
            ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id')
            : null;
        $cycleId = $hasCycleColumn ? (int) ($request->query('cycle_id', $activeCycleId ?: 0)) : 0;

        $rows = Evaluation::query()
            ->where('teacher_id', $id)
            ->when($hasCycleColumn && $cycleId > 0, function ($query) use ($cycleId) {
                $query->where('cycle_id', $cycleId);
            })
            ->where('submitted', true)
            ->where('forwarded_to_admin', true)
            ->whereNotNull('comments')
            ->where('comments', '!=', '')
            ->orderByDesc('created_at')
            ->get(['comments', 'created_at', 'updated_at']);

        $comments = $rows->map(function (Evaluation $evaluation) {
            $text = trim((string) $evaluation->comments);
            if ($text === '') {
                return null;
            }

            $at = $evaluation->created_at ?? $evaluation->updated_at;

            return [
                'text' => $text,
                'date' => $at ? $at->format('M d, Y H:i') : '',
            ];
        })->filter()->values();

        return response()->json($comments);
    }
}


