<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\User;
use App\Models\Question;
use App\Models\EvaluationSchedule;
use App\Support\EvaluationReporting;
use App\Support\EvaluationWorkflow;
use App\Models\SystemSetting;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GuidanceDashboardController extends Controller
{
    private const MAX_QUESTIONS = 10;

    public function index()
    {
        $perPage = 10;
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycle = EvaluationSchedule::query()->where('is_active', true)->latest('id')->first();
        $availableCycles = EvaluationSchedule::query()->orderByDesc('id')->get(['id', 'semester', 'school_year', 'start_date', 'end_date', 'is_active']);
        $selectedCycleId = $hasCycleColumn ? (int) request('cycle_id', $activeCycle?->id ?? 0) : 0;
        if ($selectedCycleId <= 0 && $activeCycle) {
            $selectedCycleId = (int) $activeCycle->id;
        }

        $resultsForwardedToAdmin = SystemSetting::get('evaluation_results_forwarded_to_admin', false);
        $evaluationEndDate = SystemSetting::get('evaluation_end_date');
        $canForwardToAdminAfterDeadline = $evaluationEndDate
            ? now()->startOfDay()->gte($evaluationEndDate->copy()->startOfDay())
            : false;
        $activeStudentsCount = User::where('role', 'student')
            ->where(function($query) {
                $query->where('active', true)
                      ->orWhereNull('active');
            })
            ->count();
        $studentsWithSubmissionsCount = Evaluation::where('submitted', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->distinct('student_id')
            ->count('student_id');
        $studentsPendingSubmissionCount = max(0, $activeStudentsCount - $studentsWithSubmissionsCount);

        $evaluationsCount = Evaluation::where('submitted', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->count();
        $teachersCount = User::where('role', 'teacher')->count();

        // Calculate average rating across all evaluations
        $allEvaluations = Evaluation::where('submitted', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->get();
        $totalRatings = 0;
        $ratingCount = 0;
        
        foreach ($allEvaluations as $eval) {
            if (is_array($eval->answers) && count($eval->answers) > 0) {
                $totalRatings += array_sum($eval->answers);
                $ratingCount += count($eval->answers);
            }
        }
        
        $averageRating = $ratingCount > 0 ? $totalRatings / $ratingCount : 0;

        // Get teacher statistics
        $teachers = User::where('role', 'teacher')->get();
        $teacherStats = [];

        foreach ($teachers as $teacher) {
            $evaluations = Evaluation::where('teacher_id', $teacher->id)
                ->where('submitted', true)
                ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                    $query->where('cycle_id', $selectedCycleId);
                })
                ->get();

            $teacherTotalRatings = 0;
            $teacherRatingCount = 0;

            foreach ($evaluations as $eval) {
                if (is_array($eval->answers) && count($eval->answers) > 0) {
                    $teacherTotalRatings += array_sum($eval->answers);
                    $teacherRatingCount += count($eval->answers);
                }
            }

            $submittedCount = $evaluations->count();
            $forwardedCount = $evaluations->where('forwarded_to_admin', true)->count();

            $teacherStats[] = [
                'teacher_id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'evaluation_count' => $submittedCount,
                'average_rating' => $teacherRatingCount > 0 ? $teacherTotalRatings / $teacherRatingCount : 0,
                'all_forwarded_to_admin' => $submittedCount > 0 && $forwardedCount === $submittedCount,
            ];
        }

        // Sort by average rating
        usort($teacherStats, function($a, $b) {
            return $b['average_rating'] <=> $a['average_rating'];
        });

        // Get all questions for Guidance dashboard
        $allQuestions = Question::orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'questions_page')
            ->withQueryString();
        $questionsCount = Question::count();

        // Get students with their courses, year levels, and subjects (no per-student evaluation payloads)
        $students = User::where('role', 'student')
            ->with([
                'course' => function($query) {
                    $query->select('courses.id', 'courses.code', 'courses.name');
                },
                'subjects' => function($query) {
                    // Include course_id so we can resolve the student's course via subjects
                    $query->select('subjects.id', 'subjects.code', 'subjects.name', 'subjects.teacher_id', 'subjects.course_id');
                },
                'subjects.teacher' => function($query) {
                    $query->select('users.id', 'users.name', 'users.email');
                },
                // Load the course for each subject so we can infer student's course when user.course_id is null
                'subjects.course' => function($query) {
                    $query->select('courses.id', 'courses.code', 'courses.name');
                },
            ])
            ->orderBy('course_id')
            ->orderBy('year_level')
            ->orderBy('name')
            ->paginate($perPage, ['*'], 'students_page')
            ->withQueryString();

        $teacherStatsCollection = collect($teacherStats);
        $teacherStatsPage = LengthAwarePaginator::resolveCurrentPage('teachers_page');
        $teacherStats = new LengthAwarePaginator(
            $teacherStatsCollection->forPage($teacherStatsPage, $perPage)->values(),
            $teacherStatsCollection->count(),
            $perPage,
            $teacherStatsPage,
            [
                'path' => request()->url(),
                'pageName' => 'teachers_page',
                'query' => request()->query(),
            ]
        );

        $evaluationParticipationSummary = EvaluationReporting::participationByCourseAndYearLevel();

        $activeStudentQuery = User::query()
            ->where('role', 'student')
            ->where(function ($q) {
                $q->where('active', true)->orWhereNull('active');
            });

        // Per course: students whose primary course matches OR who take at least one subject in that department
        // (matches dean scoping). List every course so empty departments still appear.
        $monitoringByDepartment = [];
        foreach (Course::orderBy('code')->get(['id', 'code', 'name']) as $course) {
            $courseId = $course->id;
            $scoped = (clone $activeStudentQuery)->where(function ($q) use ($courseId) {
                $q->where('course_id', $courseId)
                    ->orWhereHas('subjects', function ($q2) use ($courseId) {
                        $q2->where('course_id', $courseId);
                    });
            });
            $total = (clone $scoped)->count();
            $done = (clone $scoped)
                ->whereHas('evaluations', function ($q) use ($selectedCycleId, $hasCycleColumn) {
                    $q->where('submitted', true);
                    if ($selectedCycleId > 0 && $hasCycleColumn) {
                        $q->where('cycle_id', $selectedCycleId);
                    }
                })
                ->count();
            $pct = $total > 0 ? (int) round(($done / $total) * 100) : 0;
            $monitoringByDepartment[] = [
                'code' => $course->code,
                'name' => $course->name,
                'percent' => $pct,
                'completed' => $done,
                'total' => $total,
            ];
        }

        // Students with no course and no subject enrollments (truly unassigned)
        $unassignedScoped = (clone $activeStudentQuery)
            ->whereNull('course_id')
            ->whereDoesntHave('subjects');
        $unassignedTotal = (clone $unassignedScoped)->count();
        if ($unassignedTotal > 0) {
            $unassignedWithEval = (clone $unassignedScoped)
                ->whereHas('evaluations', function ($q) use ($selectedCycleId, $hasCycleColumn) {
                    $q->where('submitted', true);
                    if ($selectedCycleId > 0 && $hasCycleColumn) {
                        $q->where('cycle_id', $selectedCycleId);
                    }
                })
                ->count();
            $monitoringByDepartment[] = [
                'code' => '—',
                'name' => 'Students not assigned to a department',
                'percent' => (int) round(($unassignedWithEval / $unassignedTotal) * 100),
                'completed' => $unassignedWithEval,
                'total' => $unassignedTotal,
            ];
        }

        return view('guidance.dashboard', compact(
            'evaluationsCount',
            'teachersCount',
            'activeStudentsCount',
            'studentsWithSubmissionsCount',
            'studentsPendingSubmissionCount',
            'resultsForwardedToAdmin',
            'canForwardToAdminAfterDeadline',
            'evaluationEndDate',
            'averageRating',
            'teacherStats',
            'allQuestions',
            'questionsCount',
            'students',
            'monitoringByDepartment',
            'evaluationParticipationSummary',
            'availableCycles',
            'selectedCycleId',
            'activeCycle'
        ));
    }

    public function getTeacherDetails(Request $request, User $teacher)
    {
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id');
        $selectedCycleId = $hasCycleColumn ? (int) $request->query('cycle_id', $activeCycleId ?: 0) : 0;
        $evaluations = Evaluation::where('teacher_id', $teacher->id)
            ->where('submitted', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->get();

        $totalRatings = 0;
        $ratingCount = 0;
        $questionTotals = [];
        $questionCounts = [];

        foreach ($evaluations as $eval) {
            if (is_array($eval->answers)) {
                foreach ($eval->answers as $questionId => $rating) {
                    if (!isset($questionTotals[$questionId])) {
                        $questionTotals[$questionId] = 0;
                        $questionCounts[$questionId] = 0;
                    }
                    $questionTotals[$questionId] += $rating;
                    $questionCounts[$questionId]++;
                    $totalRatings += $rating;
                    $ratingCount++;
                }
            }
        }

        $questions = Question::all()->keyBy('id');
        $questionAverages = [];

        foreach ($questionTotals as $questionId => $total) {
            if (isset($questions[$questionId])) {
                $questionAverages[] = [
                    'question' => $questions[$questionId]->text,
                    'average' => $total / $questionCounts[$questionId],
                ];
            }
        }

        $commentEvaluations = $evaluations
            ->filter(fn ($e) => filled(trim((string) ($e->comments ?? ''))))
            ->values();
        $commentsCount = $commentEvaluations->count();
        $recentComments = $commentEvaluations
            ->sortByDesc('updated_at')
            ->take(5)
            ->map(function ($evaluation) {
                return [
                    'comment' => trim((string) $evaluation->comments),
                    'submitted_at' => optional($evaluation->updated_at)->format('M d, Y H:i'),
                ];
            })
            ->values();

        return response()->json([
            'name' => $teacher->name,
            'email' => $teacher->email,
            'evaluation_count' => $evaluations->count(),
            'average_rating' => $ratingCount > 0 ? $totalRatings / $ratingCount : 0,
            'question_averages' => $questionAverages,
            'comments_count' => $commentsCount,
            'recent_comments' => $recentComments,
        ]);
    }

    public function getEvaluationDetails(Request $request, Evaluation $evaluation)
    {
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id');
        $selectedCycleId = $hasCycleColumn ? (int) $request->query('cycle_id', $activeCycleId ?: 0) : 0;
        if ($hasCycleColumn && $selectedCycleId > 0 && (int) $evaluation->cycle_id !== $selectedCycleId) {
            abort(404, 'Evaluation not found for selected cycle.');
        }

        $evaluation->load(['teacher']);
        
        $questions = Question::all()->keyBy('id');
        $answers = [];
        
        foreach ($evaluation->answers as $questionId => $answer) {
            if (isset($questions[$questionId])) {
                $answers[] = [
                    'question' => $questions[$questionId]->text,
                    'answer' => $this->formatAnswer($answer),
                ];
            }
        }

        return response()->json([
            'student' => EvaluationReporting::anonymousStudentLabel(),
            'teacher' => $evaluation->teacher->name,
            'submitted_at' => $evaluation->updated_at->format('M d, Y H:i'),
            'answers' => $answers,
            'comments' => filled(trim((string) ($evaluation->comments ?? ''))) ? trim((string) $evaluation->comments) : null,
        ]);
    }

    public function generateReport(Request $request, User $teacher)
    {
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id');
        $selectedCycleId = $hasCycleColumn ? (int) $request->query('cycle_id', $activeCycleId ?: 0) : 0;
        $evaluations = Evaluation::where('teacher_id', $teacher->id)
            ->where('submitted', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->get();

        $totalRatings = 0;
        $ratingCount = 0;
        $questionTotals = [];
        $questionCounts = [];

        foreach ($evaluations as $eval) {
            if (is_array($eval->answers)) {
                foreach ($eval->answers as $questionId => $rating) {
                    if (!isset($questionTotals[$questionId])) {
                        $questionTotals[$questionId] = 0;
                        $questionCounts[$questionId] = 0;
                    }
                    $questionTotals[$questionId] += $rating;
                    $questionCounts[$questionId]++;
                    $totalRatings += $rating;
                    $ratingCount++;
                }
            }
        }

        $questions = Question::all()->keyBy('id');
        $report = "TEACHER PERFORMANCE REPORT\n";
        $report .= "=========================\n\n";
        $report .= "Teacher: {$teacher->name}\n";
        $report .= "Email: {$teacher->email}\n";
        $report .= "Report Generated: " . now()->format('M d, Y H:i') . "\n\n";
        $report .= "SUMMARY\n";
        $report .= "-------\n";
        $report .= "Total Evaluations: {$evaluations->count()}\n";
        $report .= "Average Rating: " . number_format($ratingCount > 0 ? $totalRatings / $ratingCount : 0, 2) . " / 5.0\n\n";
        $report .= "QUESTION BREAKDOWN\n";
        $report .= "------------------\n";

        foreach ($questionTotals as $questionId => $total) {
            if (isset($questions[$questionId])) {
                $avg = $total / $questionCounts[$questionId];
                $report .= "{$questions[$questionId]->text}: " . number_format($avg, 2) . " / 5.0\n";
            }
        }

        return response($report)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="teacher_report_' . $teacher->id . '.txt"');
    }

    // Question Management - Guidance Only
    public function storeQuestion(Request $request)
    {
        if (Question::count() >= self::MAX_QUESTIONS) {
            return redirect()->route('guidance.dashboard', ['section' => 'questions'])
                ->with('error', 'Question limit reached. You can only keep up to 10 questions.');
        }

        $validated = $request->validate([
            'text' => 'required|string',
            'active' => 'boolean',
        ]);

        Question::create([
            'text' => $validated['text'],
            // New questions stay as drafts until "Submit to Admin" is clicked.
            'active' => $request->has('active'),
            'approved' => false,
            'submitted_by_role' => null,
        ]);

        return redirect()->route('guidance.dashboard', ['section' => 'questions'])
            ->with('status', 'Question saved. Click "Submit to Admin" to publish.');
    }

    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'active' => 'boolean',
        ]);

        $question->text = $validated['text'];
        $question->active = $request->has('active');
        $question->save();

        return redirect()->route('guidance.dashboard', ['section' => 'questions'])
            ->with('status', 'Question updated successfully!');
    }

    public function toggleQuestion(Question $question)
    {
        $question->active = !$question->active;
        $question->save();

        return redirect()->route('guidance.dashboard', ['section' => 'questions'])
            ->with('status', 'Question status updated!');
    }

    public function deleteQuestion(Question $question)
    {
        $question->delete();

        return redirect()->route('guidance.dashboard', ['section' => 'questions'])
            ->with('status', 'Question deleted successfully!');
    }

    public function forwardQuestion(Question $question)
    {
        // Guidance submission is treated as approved.
        $question->approved = true;
        $question->submitted_by_role = 'guidance';
        $question->approved_by = auth()->id();
        $question->save();

        return redirect()->route('guidance.dashboard', ['section' => 'questions'])
            ->with('status', 'Question submitted to Admin and approved.');
    }

    public function forwardAllQuestions()
    {
        // Mark all draft questions as submitted by Guidance and approved.
        Question::where('approved', false)->update([
            'approved' => true,
            'submitted_by_role' => 'guidance',
            'approved_by' => auth()->id(),
        ]);

        return redirect()->route('guidance.dashboard', ['section' => 'questions'])
            ->with('status', 'All questions submitted to Admin and approved.');
    }

    public function evaluationMonitoring()
    {
        return redirect()->route('guidance.dashboard', ['section' => 'evaluation-monitoring']);
    }

    public function teacherPerformance(Request $request)
    {
        $this->ensureGuidanceOrHr();

        $request->query->set('section', 'teacher-performance');

        return $this->index();
    }

    /**
     * Mark every evaluation row as forwarded to Admin (Guidance only, one global action).
     */
    public function forwardAll(Request $request): JsonResponse
    {
        abort_unless(auth()->check() && auth()->user()->role === 'guidance', 403, 'Only Guidance can forward evaluation results.');

        $evaluationEndDate = SystemSetting::get('evaluation_end_date');
        $canForwardToAdminAfterDeadline = $evaluationEndDate
            ? now()->startOfDay()->gte($evaluationEndDate->copy()->startOfDay())
            : false;

        if (! $canForwardToAdminAfterDeadline) {
            return response()->json([
                'success' => false,
                'message' => 'Forwarding is not available until the evaluation end date is reached.',
            ], 422);
        }

        DB::table('evaluations')->update([
            'forwarded_to_admin' => true,
            'updated_at' => now(),
        ]);

        SystemSetting::set('evaluation_results_forwarded_to_admin', true, 'boolean', 'Guidance has forwarded evaluation results to admin');
        SystemSetting::set('evaluation_results_forwarded_to_deans', false, 'boolean', 'Admin has forwarded evaluation results to deans');

        return response()->json(['success' => true]);
    }

    private function ensureGuidanceOrHr(): void
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['guidance', 'hr'], true),
            403
        );
    }

    public function forwardEvaluationsToAdmin()
    {
        $submittedCount = Evaluation::where('submitted', true)->count();
        if ($submittedCount === 0) {
            return redirect()->route('guidance.dashboard')
                ->with('error', 'No submitted evaluations found to forward.');
        }

        $evaluationEndDate = SystemSetting::get('evaluation_end_date');
        $canForwardToAdminAfterDeadline = $evaluationEndDate
            ? now()->startOfDay()->gte($evaluationEndDate->copy()->startOfDay())
            : false;

        if (!$canForwardToAdminAfterDeadline) {
            return redirect()->route('guidance.dashboard')
                ->with('error', 'Cannot forward yet: wait until the evaluation end date is reached.');
        }

        EvaluationWorkflow::markAllSubmittedForwardedToAdmin();

        SystemSetting::set('evaluation_results_forwarded_to_admin', true, 'boolean', 'Guidance has forwarded evaluation results to admin');
        SystemSetting::set('evaluation_results_forwarded_to_deans', false, 'boolean', 'Admin has forwarded evaluation results to deans');

        return redirect()->route('guidance.dashboard')
            ->with('status', 'Evaluation results forwarded to Admin.');
    }

    private function formatAnswer($answer)
    {
        $ratings = [
            1 => 'Poor',
            2 => 'Fair',
            3 => 'Good',
            4 => 'Very Good',
            5 => 'Excellent',
        ];

        return isset($ratings[$answer]) ? $ratings[$answer] : $answer;
    }
}
