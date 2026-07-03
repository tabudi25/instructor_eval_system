<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\User;
use App\Models\Question;
use App\Support\EvaluationReporting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HrDashboardController extends Controller
{
    public function index()
    {
        $evaluationsCount = Evaluation::where('submitted', true)->count();
        $teachersCount = User::where('role', 'teacher')->count();
        $activeStudentsCount = User::where('role', 'student')
            ->whereHas('evaluations', function($query) {
                $query->where('submitted', true);
            })
            ->count();

        // Calculate average rating across all evaluations
        $allEvaluations = Evaluation::where('submitted', true)->get();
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
                ->get();

            $teacherTotalRatings = 0;
            $teacherRatingCount = 0;

            foreach ($evaluations as $eval) {
                if (is_array($eval->answers) && count($eval->answers) > 0) {
                    $teacherTotalRatings += array_sum($eval->answers);
                    $teacherRatingCount += count($eval->answers);
                }
            }

            $teacherStats[] = [
                'teacher_id' => $teacher->id,
                'name' => $teacher->name,
                'email' => $teacher->email,
                'evaluation_count' => $evaluations->count(),
                'average_rating' => $teacherRatingCount > 0 ? $teacherTotalRatings / $teacherRatingCount : 0,
            ];
        }

        // Sort by average rating
        usort($teacherStats, function($a, $b) {
            return $b['average_rating'] <=> $a['average_rating'];
        });

        $evaluationParticipationSummary = EvaluationReporting::participationByCourseAndYearLevel();

        // Get all questions for HR dashboard
        $allQuestions = Question::orderBy('created_at', 'desc')->get();
        $questionsCount = Question::count();

        // Get students with their courses, year levels, and subjects
        $students = User::where('role', 'student')
            ->with([
                'course' => function($query) {
                    $query->select('courses.id', 'courses.code', 'courses.name');
                },
                'subjects' => function($query) {
                    $query->select('subjects.id', 'subjects.code', 'subjects.name', 'subjects.teacher_id');
                },
                'subjects.teacher' => function($query) {
                    $query->select('users.id', 'users.name', 'users.email');
                }
            ])
            ->orderBy('course_id')
            ->orderBy('year_level')
            ->orderBy('name')
            ->get();

        return view('dashboards.hr', compact(
            'evaluationsCount',
            'teachersCount',
            'activeStudentsCount',
            'averageRating',
            'teacherStats',
            'evaluationParticipationSummary',
            'allQuestions',
            'questionsCount',
            'students'
        ));
    }

    public function getTeacherDetails(User $teacher)
    {
        $evaluations = Evaluation::where('teacher_id', $teacher->id)
            ->where('submitted', true)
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

        $commentsCount = $evaluations->filter(fn ($e) => ! empty($e->comments))->count();

        return response()->json([
            'name' => $teacher->name,
            'email' => $teacher->email,
            'evaluation_count' => $evaluations->count(),
            'average_rating' => $ratingCount > 0 ? $totalRatings / $ratingCount : 0,
            'question_averages' => $questionAverages,
            'comments_count' => $commentsCount,
            'recent_comments' => [],
        ]);
    }

    public function getEvaluationDetails(Evaluation $evaluation)
    {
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
            'comments' => null,
        ]);
    }

    public function generateReport(User $teacher)
    {
        $evaluations = Evaluation::where('teacher_id', $teacher->id)
            ->where('submitted', true)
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

    // Question Management - HR Only
    public function storeQuestion(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'active' => 'boolean',
        ]);

        Question::create([
            'text' => $validated['text'],
            'active' => $request->has('active'),
        ]);

        return redirect()->route('hr.dashboard')
            ->with('status', 'Question created successfully!');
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

        return redirect()->route('hr.dashboard')
            ->with('status', 'Question updated successfully!');
    }

    public function toggleQuestion(Question $question)
    {
        $question->active = !$question->active;
        $question->save();

        return redirect()->route('hr.dashboard')
            ->with('status', 'Question status updated!');
    }

    public function deleteQuestion(Question $question)
    {
        $question->delete();

        return redirect()->route('hr.dashboard')
            ->with('status', 'Question deleted successfully!');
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


