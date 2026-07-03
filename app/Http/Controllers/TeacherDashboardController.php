<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Evaluation;
use App\Models\Question;
use App\Support\EvaluationReporting;
use App\Support\EvaluationWorkflow;
use App\Models\Subject;
use App\Models\SystemSetting;
use App\Models\EvaluationSchedule;
use Illuminate\Support\Facades\Schema;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        return $this->dashboard();
    }

    public function dashboard()
    {
        $data = $this->buildTeacherPageData();

        return view('teacher.dashboard', $data);
    }

    public function subjects()
    {
        $data = $this->buildTeacherPageData();

        return view('teacher.subjects', $data);
    }

    public function evaluations()
    {
        $data = $this->buildTeacherPageData();

        return view('teacher.evaluations', $data);
    }

    private function buildTeacherPageData()
    {
        $perPage = 10;
        $teacher = Auth::user();
        $teacher->load('course');
        $activeCycleId = Schema::hasColumn('evaluations', 'cycle_id')
            ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id')
            : null;

        $assignedSubjects = Subject::query()
            ->where('teacher_id', $teacher->id)
            ->with('course')
            ->orderBy('year_level')
            ->orderBy('semester')
            ->orderBy('code')
            ->paginate($perPage)
            ->withQueryString();

        $allEvaluationsQuery = Evaluation::where('teacher_id', $teacher->id)
            ->where('submitted', true)
            ->when($activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->where(function ($q) {
                $q->where('forwarded_to_teacher', true)
                    ->orWhere('sent_to_teacher', true);
            })
            ->with(['teacher.course', 'teacher.taughtSubjects.course'])
            ->orderBy('updated_at', 'desc');

        $allEvaluationsForStats = (clone $allEvaluationsQuery)->get();
        $allEvaluations = (clone $allEvaluationsQuery)->paginate($perPage)->withQueryString();

        // Teachers only see final results after Admin->Dean forwarding stage is approved.
        if (!SystemSetting::get('evaluation_results_forwarded_to_deans', false)) {
            $allEvaluationsForStats = collect();
            $allEvaluations = collect();
        }

        $receivedEvaluations = $allEvaluationsForStats->count();

        // Calculate average rating
        $totalRatings = 0;
        $ratingCount = 0;

        foreach ($allEvaluationsForStats as $eval) {
            if (is_array($eval->answers) && count($eval->answers) > 0) {
                $totalRatings += array_sum($eval->answers);
                $ratingCount += count($eval->answers);
            }
        }

        $averageRating = $ratingCount > 0 ? $totalRatings / $ratingCount : 0;

        // Calculate rating trend (compare recent vs older evaluations)
        $recentEvals = $allEvaluationsForStats->take(ceil($allEvaluationsForStats->count() / 2));
        $olderEvals = $allEvaluationsForStats->skip(ceil($allEvaluationsForStats->count() / 2));

        $recentTotal = 0;
        $recentCount = 0;
        foreach ($recentEvals as $eval) {
            if (is_array($eval->answers) && count($eval->answers) > 0) {
                $recentTotal += array_sum($eval->answers);
                $recentCount += count($eval->answers);
            }
        }

        $olderTotal = 0;
        $olderCount = 0;
        foreach ($olderEvals as $eval) {
            if (is_array($eval->answers) && count($eval->answers) > 0) {
                $olderTotal += array_sum($eval->answers);
                $olderCount += count($eval->answers);
            }
        }

        $recentAvg = $recentCount > 0 ? $recentTotal / $recentCount : 0;
        $olderAvg = $olderCount > 0 ? $olderTotal / $olderCount : 0;
        $ratingTrend = $recentAvg - $olderAvg;

        // Question breakdown
        $questionTotals = [];
        $questionCounts = [];

        foreach ($allEvaluationsForStats as $eval) {
            if (is_array($eval->answers)) {
                foreach ($eval->answers as $questionId => $rating) {
                    if (!isset($questionTotals[$questionId])) {
                        $questionTotals[$questionId] = 0;
                        $questionCounts[$questionId] = 0;
                    }
                    $questionTotals[$questionId] += $rating;
                    $questionCounts[$questionId]++;
                }
            }
        }

        $questions = Question::all()->keyBy('id');
        $questionBreakdown = [];

        foreach ($questionTotals as $questionId => $total) {
            if (isset($questions[$questionId])) {
                $questionBreakdown[] = [
                    'question' => $questions[$questionId]->text,
                    'average' => $total / $questionCounts[$questionId],
                ];
            }
        }

        $teacherEvaluationParticipationByYear = EvaluationReporting::participationByYearLevelForEvaluationsOfTeacher($teacher->id);

        return compact(
            'teacher',
            'assignedSubjects',
            'receivedEvaluations',
            'averageRating',
            'ratingTrend',
            'questionBreakdown',
            'teacherEvaluationParticipationByYear',
            'allEvaluations'
        );
    }

    public function getEvaluationDetails(Evaluation $evaluation)
    {
        if ($evaluation->teacher_id !== Auth::id() || !EvaluationWorkflow::teacherCanViewResult($evaluation)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn
            ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id')
            : null;
        if ($hasCycleColumn && $activeCycleId && (int) $evaluation->cycle_id !== (int) $activeCycleId) {
            return response()->json(['error' => 'Evaluation is outside the active cycle.'], 404);
        }

        $evaluation->load(['teacher.course', 'teacher.taughtSubjects.course']);

        $questions = Question::all()->keyBy('id');
        $answers = [];
        $totalRating = 0;
        $ratingCount = 0;

        foreach (($evaluation->answers ?? []) as $questionId => $answer) {
            if (isset($questions[$questionId])) {
                $answers[] = [
                    'question' => $questions[$questionId]->text,
                    'answer' => $this->formatAnswer($answer),
                ];
                $totalRating += $answer;
                $ratingCount++;
            }
        }

        $courseLabel = 'N/A';
        if ($evaluation->teacher) {
            if ($evaluation->teacher->course) {
                $courseLabel = $evaluation->teacher->course->code . ' - ' . $evaluation->teacher->course->name;
            } elseif ($evaluation->teacher->taughtSubjects && $evaluation->teacher->taughtSubjects->count() > 0) {
                $teacherSubject = $evaluation->teacher->taughtSubjects->first();
                if ($teacherSubject && $teacherSubject->course) {
                    $courseLabel = $teacherSubject->course->code . ' - ' . $teacherSubject->course->name;
                }
            }
        }

        $writtenComments = Evaluation::query()
            ->where('teacher_id', (int) Auth::id())
            ->when($activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->where('submitted', true)
            ->where(function ($q) {
                $q->where('forwarded_to_teacher', true)
                    ->orWhere('sent_to_teacher', true);
            })
            ->whereNotNull('comments')
            ->where('comments', '!=', '')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get(['id', 'comments', 'created_at', 'updated_at'])
            ->map(function (Evaluation $row) {
                $text = trim((string) $row->comments);
                if ($text === '') {
                    return null;
                }
                $at = $row->created_at ?? $row->updated_at;

                return [
                    'evaluation_id' => (int) $row->id,
                    'text' => $text,
                    'date' => $at ? $at->format('M d, Y H:i') : '',
                ];
            })
            ->filter()
            ->values()
            ->all();

        return response()->json([
            'evaluator' => EvaluationReporting::anonymousStudentLabel(),
            'course' => $courseLabel,
            'submitted_at' => $evaluation->updated_at->format('M d, Y H:i'),
            'average_rating' => $ratingCount > 0 ? $totalRating / $ratingCount : 0,
            'answers' => $answers,
            'written_comments' => $writtenComments,
        ]);
    }

    private function formatAnswer($answer)
    {
        $ratings = [
            1 => 'Poor (1/5)',
            2 => 'Fair (2/5)',
            3 => 'Good (3/5)',
            4 => 'Very Good (4/5)',
            5 => 'Excellent (5/5)',
        ];

        return isset($ratings[$answer]) ? $ratings[$answer] : $answer;
    }
}


