<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Question;
use App\Models\Evaluation;
use App\Models\Course;
use App\Models\Subject;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use App\Models\EvaluationSchedule;
use App\Support\EvaluationReporting;
use App\Support\EvaluationWorkflow;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    use Auditable;
    public function index(Request $request)
    {
        $perPage = 10;
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeEvaluationSchedule = EvaluationSchedule::where('is_active', true)
            ->latest('id')
            ->first();
        $availableCycles = EvaluationSchedule::orderByDesc('id')
            ->get(['id', 'semester', 'school_year', 'start_date', 'end_date', 'is_active']);
        $selectedCycleId = $hasCycleColumn ? (int) $request->get('cycle_id', $activeEvaluationSchedule?->id ?? 0) : 0;
        if ($selectedCycleId <= 0 && $activeEvaluationSchedule) {
            $selectedCycleId = (int) $activeEvaluationSchedule->id;
        }

        $teachersCount = User::where('role', 'teacher')->count();
        $deansCount = User::where('role', 'dean')->count();
        $studentsCount = User::where('role', 'student')->count();
        $questionsCount = Question::count();
        $evaluationsCount = Evaluation::where('submitted', true)
            ->where('forwarded_to_admin', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->count();

        $teachers = User::whereIn('role', ['teacher', 'dean'])
            ->with(['course' => function($query) {
                $query->select('courses.id', 'courses.code', 'courses.name');
            }])
            ->orderBy('name')
            ->paginate($perPage, ['*'], 'teachers_page')
            ->withQueryString();
        $students = User::where('role', 'student')
            ->with([
                'course' => function($query) {
                    $query->select('courses.id', 'courses.code', 'courses.name');
                },
                'subjects' => function($query) {
                    $query->select('subjects.id', 'subjects.code', 'subjects.name');
                }
            ])
            ->orderBy('course_id')
            ->orderBy('name')
            ->paginate($perPage, ['*'], 'students_page')
            ->withQueryString();
        $allQuestions = Question::orderBy('created_at', 'desc')->get();
        $allEvaluations = Evaluation::with(['student', 'teacher'])
            ->where('submitted', true)
            ->where('forwarded_to_admin', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->orderBy('updated_at', 'desc')
            ->get();
        $courses = Course::orderBy('name')->get();
        
        // Subjects with pagination and course filtering
        $courseFilter = $request->get('course_filter');
        $subjectsQuery = Subject::with(['course', 'teacher']);
        
        if ($courseFilter) {
            $subjectsQuery->where('course_id', $courseFilter);
        }
        
        $subjects = $subjectsQuery->orderBy('course_id')
            ->orderBy('year_level')
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString(); // Preserve query parameters in pagination links

        // Organize subjects by course, year level, and semester for the organized view
        $organizedSubjects = [];
        
        // Initialize all courses with empty data
        foreach ($courses as $course) {
            $organizedSubjects[$course->id] = [
                'course' => $course,
                'total_subjects' => 0,
                'years' => []
            ];
        }
        
        // Organize subjects by course
        $allSubjects = Subject::with(['course', 'teacher'])
            ->orderBy('course_id')
            ->orderBy('year_level')
            ->orderBy('semester')
            ->orderBy('code')
            ->get();
        
        foreach ($allSubjects as $subject) {
            $courseId = $subject->course_id;
            
            // Skip subjects without a course or with invalid course_id
            if (!$courseId || !isset($organizedSubjects[$courseId])) {
                continue;
            }
            
            $yearLevel = $subject->year_level ?? 0;
            $semester = $subject->semester ?? 'unspecified';
            
            if (!isset($organizedSubjects[$courseId]['years'][$yearLevel])) {
                $organizedSubjects[$courseId]['years'][$yearLevel] = [];
            }
            
            if (!isset($organizedSubjects[$courseId]['years'][$yearLevel][$semester])) {
                $organizedSubjects[$courseId]['years'][$yearLevel][$semester] = [];
            }
            
            $organizedSubjects[$courseId]['years'][$yearLevel][$semester][] = $subject;
            $organizedSubjects[$courseId]['total_subjects']++;
        }

        // Get system settings (active schedule-aware)
        $recentEvaluationSchedules = EvaluationSchedule::orderByDesc('id')
            ->limit(10)
            ->get();

        $evaluationStartDate = $activeEvaluationSchedule?->start_date ?? SystemSetting::get('evaluation_start_date');
        $evaluationEndDate = $activeEvaluationSchedule?->end_date ?? SystemSetting::get('evaluation_end_date');
        $anonymousEvaluation = SystemSetting::get('anonymous_evaluation', false);
        $minRating = $activeEvaluationSchedule?->min_rating ?? SystemSetting::get('min_rating', 1);
        $maxRating = $activeEvaluationSchedule?->max_rating ?? SystemSetting::get('max_rating', 5);
        $evaluationSemester = $activeEvaluationSchedule?->semester ?? '1st Sem';
        $evaluationSchoolYear = $activeEvaluationSchedule?->school_year ?? now()->format('Y') . '-' . now()->addYear()->format('Y');
        $autoCloseEvaluations = SystemSetting::get('auto_close_evaluations', false);
        $resultsForwardedToAdmin = SystemSetting::get('evaluation_results_forwarded_to_admin', false);
        $resultsForwardedToDeans = SystemSetting::get('evaluation_results_forwarded_to_deans', false);

        // Dashboard Alerts
        $alerts = [];
        
        // Check for teachers with no evaluations
        $teachersWithoutEvaluations = User::where('role', 'teacher')
            ->whereDoesntHave('receivedEvaluations', function($query) use ($selectedCycleId, $hasCycleColumn) {
                $query->where('submitted', true);
                if ($selectedCycleId > 0 && $hasCycleColumn) {
                    $query->where('cycle_id', $selectedCycleId);
                }
            })
            ->count();
        
        if ($teachersWithoutEvaluations > 0) {
            $alerts[] = [
                'type' => 'warning',
                'message' => "{$teachersWithoutEvaluations} teacher(s) have no evaluations yet.",
                'icon' => 'fa-exclamation-triangle'
            ];
        }

        // Check evaluation deadline - Alert 1 day before
        if ($evaluationEndDate) {
            $daysUntilDeadline = Carbon::parse($evaluationEndDate)->diffInDays(now(), false);
            if ($daysUntilDeadline <= 1 && $daysUntilDeadline >= 0) {
                $alerts[] = [
                    'type' => $daysUntilDeadline <= 0 ? 'danger' : 'warning',
                    'message' => $daysUntilDeadline <= 0 
                        ? "Evaluation deadline has passed!" 
                        : "Evaluation deadline in {$daysUntilDeadline} day(s).",
                    'icon' => 'fa-clock'
                ];
            }
        }

        // Check locked accounts
        $lockedAccounts = User::whereNotNull('locked_at')->count();
        if ($lockedAccounts > 0) {
            $alerts[] = [
                'type' => 'info',
                'message' => "{$lockedAccounts} account(s) are currently locked.",
                'icon' => 'fa-lock'
            ];
        }

        // Aggregate evaluation ratings by teacher and question
        $evaluationRatings = [];
        $submittedEvaluations = Evaluation::where('submitted', true)
            ->where('forwarded_to_admin', true)
            ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                $query->where('cycle_id', $selectedCycleId);
            })
            ->with(['teacher.course', 'student'])
            ->get();
        
        foreach ($submittedEvaluations as $evaluation) {
            $teacherId = $evaluation->teacher_id;
            if (!isset($evaluationRatings[$teacherId])) {
                $evaluationRatings[$teacherId] = [
                    'teacher' => $evaluation->teacher,
                    'questions' => []
                ];
            }
            
            if (is_array($evaluation->answers)) {
                foreach ($evaluation->answers as $questionId => $rating) {
                    if (!isset($evaluationRatings[$teacherId]['questions'][$questionId])) {
                        $evaluationRatings[$teacherId]['questions'][$questionId] = [
                            'ratings' => [],
                            'total' => 0,
                            'count' => 0
                        ];
                    }
                    $evaluationRatings[$teacherId]['questions'][$questionId]['ratings'][] = $rating;
                    $evaluationRatings[$teacherId]['questions'][$questionId]['total'] += $rating;
                    $evaluationRatings[$teacherId]['questions'][$questionId]['count']++;
                }
            }
        }
        
        // Calculate averages for each teacher-question combination
        foreach ($evaluationRatings as $teacherId => &$teacherData) {
            foreach ($teacherData['questions'] as $questionId => &$questionData) {
                if ($questionData['count'] > 0) {
                    $questionData['average'] = round($questionData['total'] / $questionData['count'], 2);
                } else {
                    $questionData['average'] = 0;
                }
            }
        }

        // Organize evaluations by course - Start with all courses
        $evaluationsByCourse = [];
        
        // First, add all courses (even without evaluations)
        foreach ($courses as $course) {
            $evaluationsByCourse[$course->id] = [
                'course_id' => $course->id,
                'course_name' => $course->name,
                'teachers' => [],
                'department_teacher_count' => 0,
            ];
        }
        
        // Then, add teachers with evaluations to their respective courses
        // Only include teachers that have a course assigned (exclude uncategorized)
        foreach ($evaluationRatings as $teacherId => $teacherData) {
            $teacher = $teacherData['teacher'];
            $courseId = $teacher->course_id;
            
            // Only add teachers that have a course assigned
            if ($courseId && isset($evaluationsByCourse[$courseId])) {
                $evaluationsByCourse[$courseId]['teachers'][$teacherId] = $teacherData;
            }
            // Uncategorized teachers are now excluded
        }

        // Keep teacher-count logic consistent with evaluation modal:
        // count all teachers assigned to this department/course.
        foreach ($evaluationsByCourse as $courseId => &$courseData) {
            $courseData['department_teacher_count'] = User::where('role', 'teacher')
                ->where('course_id', $courseId)
                ->count();
        }
        unset($courseData);

        return view('admin.dashboard', compact(
            'teachersCount', 
            'deansCount',
            'studentsCount', 
            'questionsCount', 
            'evaluationsCount',
            'teachers',
            'students',
            'allQuestions',
            'allEvaluations',
            'evaluationRatings',
            'courses',
            'subjects',
            'organizedSubjects',
            'evaluationStartDate',
            'evaluationEndDate',
            'evaluationSemester',
            'evaluationSchoolYear',
            'activeEvaluationSchedule',
            'recentEvaluationSchedules',
            'anonymousEvaluation',
            'minRating',
            'maxRating',
            'autoCloseEvaluations',
            'resultsForwardedToAdmin',
            'resultsForwardedToDeans',
            'alerts',
            'evaluationsByCourse',
            'availableCycles',
            'selectedCycleId'
        ));
    }

    // Get course-specific evaluation data
    public function getCourseEvaluations(Request $request, $courseId)
    {
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        if (!SystemSetting::get('evaluation_results_forwarded_to_admin', false)) {
            return response()->json(['error' => 'Results are not yet forwarded by Guidance to Admin.'], 403);
        }

        $activeCycleId = EvaluationSchedule::where('is_active', true)->latest('id')->value('id');
        $selectedCycleId = $hasCycleColumn ? (int) $request->query('cycle_id', $activeCycleId ?: 0) : 0;

        // Handle uncategorized teachers
        if ($courseId === 'uncategorized') {
            $submittedEvaluations = Evaluation::where('submitted', true)
                ->where('forwarded_to_admin', true)
                ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                    $query->where('cycle_id', $selectedCycleId);
                })
                ->whereHas('teacher', function($query) {
                    $query->whereNull('course_id');
                })
                ->with(['teacher'])
                ->get();
            $evaluatorCountsByYear = EvaluationReporting::participationByYearLevelUncategorizedTeachers();
        } else {
            $course = Course::find($courseId);
            if (!$course) {
                return response()->json(['error' => 'Course not found'], 404);
            }

            $submittedEvaluations = Evaluation::where('submitted', true)
                ->where('forwarded_to_admin', true)
                ->when($selectedCycleId > 0 && $hasCycleColumn, function ($query) use ($selectedCycleId) {
                    $query->where('cycle_id', $selectedCycleId);
                })
                ->whereHas('teacher', function($query) use ($courseId) {
                    $query->where('course_id', $courseId);
                })
                ->with(['teacher'])
                ->get();
            $evaluatorCountsByYear = EvaluationReporting::participationByYearLevelForTeacherCourse((int) $course->id);
        }

        $evaluationRatings = [];
        foreach ($submittedEvaluations as $evaluation) {
            $teacher = $evaluation->teacher;
            if (!$teacher) {
                continue;
            }

            // Group strictly by instructor_id (teacher_id).
            $teacherGroupingKey = (int) $evaluation->teacher_id;
            if ($teacherGroupingKey <= 0) {
                continue;
            }

            if (!isset($evaluationRatings[$teacherGroupingKey])) {
                $evaluationRatings[$teacherGroupingKey] = [
                    'teacher' => $teacher,
                    'questions' => [],
                    'comments' => [],
                ];
            }
            
            if (is_array($evaluation->answers)) {
                foreach ($evaluation->answers as $questionId => $rating) {
                    if (!isset($evaluationRatings[$teacherGroupingKey]['questions'][$questionId])) {
                        $evaluationRatings[$teacherGroupingKey]['questions'][$questionId] = [
                            'ratings' => [],
                            'total' => 0,
                            'count' => 0
                        ];
                    }
                    $evaluationRatings[$teacherGroupingKey]['questions'][$questionId]['ratings'][] = $rating;
                    $evaluationRatings[$teacherGroupingKey]['questions'][$questionId]['total'] += $rating;
                    $evaluationRatings[$teacherGroupingKey]['questions'][$questionId]['count']++;
                }
            }

            $comment = trim((string) ($evaluation->comments ?? ''));
            if ($comment !== '') {
                $evaluationRatings[$teacherGroupingKey]['comments'][] = $comment;
            }
        }

        // Calculate averages
        foreach ($evaluationRatings as $teacherId => &$teacherData) {
            foreach ($teacherData['questions'] as $questionId => &$questionData) {
                if ($questionData['count'] > 0) {
                    $questionData['average'] = round($questionData['total'] / $questionData['count'], 2);
                } else {
                    $questionData['average'] = 0;
                }
            }
        }

        // Get all questions ordered by ID
        $questions = Question::orderBy('id')->get();

        // Include all instructors in the selected department, even with no submitted evaluations.
        if ($courseId === 'uncategorized') {
            $allCourseTeachers = User::where('role', 'teacher')
                ->whereNull('course_id')
                ->orderBy('name')
                ->get(['id', 'name', 'email']);
        } else {
            $allCourseTeachers = User::where('role', 'teacher')
                ->where('course_id', $courseId)
                ->orderBy('name')
                ->get(['id', 'name', 'email']);
        }
        
        // Format teachers data for JSON response
        $formattedTeachers = [];
        foreach ($allCourseTeachers as $teacher) {
            $teacherId = (int) $teacher->id;
            $teacherData = $evaluationRatings[$teacherId] ?? [
                'questions' => [],
                'comments' => [],
            ];

            // Ensure questions data is properly formatted
            $formattedQuestions = [];
            if (isset($teacherData['questions']) && is_array($teacherData['questions'])) {
                foreach ($teacherData['questions'] as $qId => $qData) {
                    $formattedQuestions[$qId] = [
                        'average' => $qData['average'] ?? null,
                        'count' => $qData['count'] ?? 0,
                    ];
                }
            }

            $formattedTeachers[] = [
                'teacher' => [
                    'id' => $teacherId,
                    'name' => $teacher->name,
                    'email' => $teacher->email,
                ],
                'questions' => $formattedQuestions,
                'comments_count' => count($teacherData['comments'] ?? []),
                'comments' => collect($teacherData['comments'] ?? [])->take(5)->values(),
            ];
        }
        
        $courseName = ($courseId === 'uncategorized') ? 'Uncategorized' : $course->name;

        return response()->json([
            'course' => $courseName,
            'teachers' => $formattedTeachers,
            'questions' => $questions->map(function($q) {
                return ['id' => $q->id, 'text' => $q->text];
            }),
            'evaluator_counts_by_year_level' => $evaluatorCountsByYear,
        ]);
    }

    // User Management
    public function storeUser(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:teacher,student,guidance,dean,hr',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
        ];
        
        // Add conditional validation
        if ($request->role === 'student') {
            $rules['course_id'] = 'required|exists:courses,id';
            $rules['year_level'] = 'required|integer|min:1|max:4';
        } elseif ($request->role === 'dean') {
            $rules['course_id'] = 'required|exists:courses,id';
            $rules['year_level'] = 'nullable|integer|min:1|max:4';
        } else {
            $rules['course_id'] = 'nullable|exists:courses,id';
            $rules['year_level'] = 'nullable|integer|min:1|max:4';
        }
        
        $validated = $request->validate($rules);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'course_id' => $validated['course_id'] ?? null,
            'year_level' => $validated['year_level'] ?? null,
            'active' => true,
        ]);

        // Attach subjects if provided (for students)
        if ($validated['role'] === 'student' && !empty($validated['subject_ids'])) {
            $subjectData = [];
            foreach ($validated['subject_ids'] as $subjectId) {
                $subject = Subject::find($subjectId);
                if ($subject) {
                    $subjectData[$subjectId] = ['semester' => $subject->semester ?? '1st Semester'];
                }
            }
            $user->subjects()->attach($subjectData);
        }

        $this->logAction('user_created', $user, "User created: {$user->name} ({$user->email}) - Role: {$user->role}");

        return redirect()->route('admin.dashboard')
            ->with('status', 'User created successfully!');
    }

    // Add Teacher by Course
    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:teacher,dean',
            'course_id' => 'required|exists:courses,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'course_id' => $validated['course_id'],
            'active' => true,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('status', ucfirst($validated['role']) . ' added successfully!');
    }

    public function updateUser(Request $request, User $user)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
        ];
        
        // For students, course_id and year_level should be required if provided, but allow null for existing students
        if ($user->role === 'student') {
            $rules['course_id'] = 'nullable|exists:courses,id';
            $rules['year_level'] = 'nullable|integer|min:1|max:4';
        } elseif ($user->role === 'dean') {
            $rules['course_id'] = 'required|exists:courses,id';
            $rules['year_level'] = 'nullable|integer|min:1|max:4';
        } else {
            $rules['course_id'] = 'nullable|exists:courses,id';
            $rules['year_level'] = 'nullable|integer|min:1|max:4';
        }
        
        $validated = $request->validate($rules);

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'course_id' => $user->course_id,
            'year_level' => $user->year_level,
        ];

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        // Update course_id and year_level (allow empty string to set to null)
        if (isset($validated['course_id']) && $validated['course_id'] !== '') {
            $user->course_id = $validated['course_id'];
        } elseif (isset($validated['course_id']) && $validated['course_id'] === '') {
            // If course_id is explicitly set to empty, set to null
            $user->course_id = null;
        }
        
        if (isset($validated['year_level']) && $validated['year_level'] !== '') {
            $user->year_level = (int)$validated['year_level'];
        } elseif (isset($validated['year_level']) && $validated['year_level'] === '') {
            // If year_level is explicitly set to empty, set to null
            $user->year_level = null;
        }
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();

        // Update subjects for students
        if ($user->role === 'student') {
            if (isset($validated['subject_ids']) && is_array($validated['subject_ids'])) {
                $subjectData = [];
                foreach ($validated['subject_ids'] as $subjectId) {
                    $subject = Subject::find($subjectId);
                    if ($subject) {
                        $subjectData[$subjectId] = ['semester' => $subject->semester ?? '1st Semester'];
                    }
                }
                $user->subjects()->sync($subjectData);
            } else {
                // If no subjects selected, clear all subjects
                $user->subjects()->sync([]);
            }
        }

        $newValues = [
            'name' => $user->name,
            'email' => $user->email,
            'course_id' => $user->course_id,
            'year_level' => $user->year_level,
        ];

        $this->logAction('user_updated', $user, "User updated: {$user->name} ({$user->email})", $oldValues, $newValues);

        return redirect()->route('admin.dashboard')
            ->with('status', 'User updated successfully!');
    }

    public function toggleUserStatus(User $user)
    {
        // Prevent deactivating admin accounts
        if ($user->role === 'admin' && $user->id === auth()->id()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Cannot deactivate your own admin account!');
        }

        $user->active = !$user->active;
        $user->save();

        $status = $user->active ? 'activated' : 'deactivated';
        return redirect()->route('admin.dashboard')
            ->with('status', "User {$status} successfully!");
    }

    public function deleteUser(User $user)
    {
        // Prevent deleting admin accounts
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Cannot delete admin accounts!');
        }

        $userName = $user->name;
        $userEmail = $user->email;
        
        $this->logAction('user_deleted', null, "User deleted: {$userName} ({$userEmail})");
        
        $user->delete();

        return redirect()->route('admin.dashboard')
            ->with('status', 'User deleted successfully!');
    }

    // Question Management - RESTRICTED: Only Guidance can manage questions
    public function storeQuestion(Request $request)
    {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Only Guidance is permitted to add questions to the evaluation.');
    }

    public function updateQuestion(Request $request, Question $question)
    {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Only Guidance is permitted to update questions.');
    }

    public function toggleQuestion(Question $question)
    {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Only Guidance is permitted to toggle question status.');
    }

    public function deleteQuestion(Question $question)
    {
        return redirect()->route('admin.dashboard')
            ->with('error', 'Only Guidance is permitted to delete questions.');
    }

    // Evaluation Management
    public function viewEvaluation(Evaluation $evaluation)
    {
        if (!SystemSetting::get('evaluation_results_forwarded_to_admin', false)) {
            abort(403, 'Results are not yet forwarded by Guidance to Admin.');
        }

        if (!$evaluation->forwarded_to_admin) {
            abort(403, 'This evaluation is not available to Admin yet.');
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

        $teacherName = $evaluation->teacher->name ?? 'Unknown';
        $this->logAction('evaluation_viewed', $evaluation, "Evaluation viewed (anonymous student) -> Teacher {$teacherName}");

        return response()->json([
            'student' => EvaluationReporting::anonymousStudentLabel(),
            'teacher' => $teacherName,
            'submitted_at' => $evaluation->updated_at->format('M d, Y H:i'),
            'submitted' => (bool) $evaluation->submitted,
            'answers' => $answers,
            'comments' => filled(trim((string) ($evaluation->comments ?? ''))) ? trim((string) $evaluation->comments) : null,
        ]);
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

    // Password Reset
    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $oldPassword = $user->password;
        $user->password = Hash::make($validated['password']);
        $user->save();

        $this->logAction('password_reset', $user, "Password reset for user: {$user->name} ({$user->email})");

        return redirect()->route('admin.dashboard')
            ->with('status', 'Password reset successfully!');
    }

    // Account Locking
    public function lockAccount(Request $request, User $user)
    {
        if ($user->role === 'admin' && $user->id === auth()->id()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Cannot lock your own admin account!');
        }

        $validated = $request->validate([
            'lock_reason' => 'nullable|string|max:500',
        ]);

        $user->lock($validated['lock_reason'] ?? 'Account locked by administrator');

        $this->logAction('account_locked', $user, "Account locked: {$user->name} ({$user->email})", null, ['reason' => $validated['lock_reason'] ?? 'Account locked by administrator']);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Account locked successfully!');
    }

    public function unlockAccount(User $user)
    {
        $user->unlock();

        $this->logAction('account_unlocked', $user, "Account unlocked: {$user->name} ({$user->email})");

        return redirect()->route('admin.dashboard')
            ->with('status', 'Account unlocked successfully!');
    }

    // System Settings
    public function updateSystemSettings(Request $request)
    {
        $validated = $request->validate([
            'school_year' => 'nullable|string|max:20',
            'semester' => 'required|string|in:1st Sem,2nd Sem,Summer',
            'evaluation_start_date' => 'nullable|date',
            'evaluation_end_date' => 'nullable|date|after_or_equal:evaluation_start_date',
            'min_rating' => 'required|integer|min:1|max:10|lt:max_rating',
            'max_rating' => 'required|integer|min:5|max:10',
            'anonymous_evaluation' => 'boolean',
            'auto_close_evaluations' => 'boolean',
        ]);

        SystemSetting::set('evaluation_start_date', $validated['evaluation_start_date'] ?? null, 'date', 'Evaluation period start date');
        SystemSetting::set('evaluation_end_date', $validated['evaluation_end_date'] ?? null, 'date', 'Evaluation period end date');
        SystemSetting::set('min_rating', $validated['min_rating'], 'integer', 'Minimum rating value');
        SystemSetting::set('max_rating', $validated['max_rating'], 'integer', 'Maximum rating value');
        SystemSetting::set('anonymous_evaluation', $validated['anonymous_evaluation'] ?? false, 'boolean', 'Enable anonymous evaluations');
        SystemSetting::set('auto_close_evaluations', $validated['auto_close_evaluations'] ?? false, 'boolean', 'Auto-close evaluations after deadline');
        SystemSetting::set('evaluation_semester', $validated['semester'], 'string', 'Active evaluation semester');
        SystemSetting::set('evaluation_school_year', $validated['school_year'] ?? null, 'string', 'Active evaluation school year');
        if ($request->input('eval_action') === 'start') {
            if (empty($validated['evaluation_start_date']) || empty($validated['evaluation_end_date'])) {
                return redirect()->route('admin.dashboard', ['section' => 'system-settings'])
                    ->with('error', 'Start and end dates are required before starting evaluation.');
            }

            // Backfill old guidance-submitted questions so student forms are not blocked.
            Question::where('submitted_by_role', 'guidance')
                ->where('approved', false)
                ->update([
                    'approved' => true,
                    'approved_by' => auth()->id(),
                ]);

            // Keep history per semester/school-year and only one active schedule.
            EvaluationSchedule::query()->where('is_active', true)->update(['is_active' => false]);
            $schedule = EvaluationSchedule::create([
                'school_year' => $validated['school_year'] ?? null,
                'semester' => $validated['semester'],
                'start_date' => $validated['evaluation_start_date'],
                'end_date' => $validated['evaluation_end_date'],
                'min_rating' => $validated['min_rating'],
                'max_rating' => $validated['max_rating'],
                'is_active' => true,
                'started_at' => now(),
                'created_by' => auth()->id(),
            ]);

            // Sync legacy settings for existing student/timer flows.
            SystemSetting::set('evaluation_start_date', $schedule->start_date, 'date', 'Evaluation period start date');
            SystemSetting::set('evaluation_end_date', $schedule->end_date, 'date', 'Evaluation period end date');
            SystemSetting::set('min_rating', $schedule->min_rating, 'integer', 'Minimum rating value');
            SystemSetting::set('max_rating', $schedule->max_rating, 'integer', 'Maximum rating value');

            SystemSetting::set('evaluation_started', true, 'boolean', 'Whether evaluation has been started by admin');
            SystemSetting::set('evaluation_started_at', now(), 'date', 'When admin started evaluation');
        }

        $this->logAction('system_settings_updated', null, 'System settings updated');

        return redirect()->route('admin.dashboard')
            ->with('status', 'System settings updated successfully!');
    }

    public function stopEvaluation()
    {
        // Force-close evaluation by setting the end date to today.
        SystemSetting::set('evaluation_end_date', now()->toDateString(), 'date', 'Evaluation period end date');
        SystemSetting::set('auto_close_evaluations', true, 'boolean', 'Auto-close evaluations after deadline');
        SystemSetting::set('evaluation_started', false, 'boolean', 'Whether evaluation has been started by admin');
        SystemSetting::set('evaluation_started_at', null, 'date', 'When admin started evaluation');
        EvaluationSchedule::query()->where('is_active', true)->update(['is_active' => false]);

        $this->logAction('evaluation_stopped', null, 'Evaluation was stopped manually by admin');

        return redirect()->route('admin.dashboard', ['section' => 'system-settings'])
            ->with('status', 'Evaluation stopped successfully.');
    }

    public function forwardEvaluationsToDeans()
    {
        if (!SystemSetting::get('evaluation_results_forwarded_to_admin', false)) {
            return redirect()->route('admin.dashboard', ['section' => 'evaluations'])
                ->with('error', 'Guidance must forward results to Admin first.');
        }

        SystemSetting::set('evaluation_results_forwarded_to_deans', true, 'boolean', 'Admin has forwarded evaluation results to deans');

        EvaluationWorkflow::markAdminForwardedToDeans();

        return redirect()->route('admin.dashboard', ['section' => 'evaluations'])
            ->with('status', 'Evaluation results forwarded to all Deans.');
    }

    // Audit Logs
    public function auditLogs()
    {
        $logs = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.audit-logs', compact('logs'));
    }

    // Export Reports
    public function exportReport(Request $request)
    {
        $type = $request->get('type', 'pdf'); // pdf or excel
        $filter = $request->get('filter', 'all'); // all, teacher, course, semester

        // This is a placeholder - you'll need to install packages like:
        // - barryvdh/laravel-dompdf for PDF
        // - maatwebsite/excel for Excel
        
        return response()->json([
            'message' => 'Export functionality will be implemented with PDF/Excel packages',
            'type' => $type,
            'filter' => $filter
        ]);
    }

    // Subjects Management
    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code',
            'name' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'year_level' => 'required|integer|min:1|max:4',
            'semester' => 'required|string|in:1st Semester,2nd Semester,Summer',
            'subject_type' => 'required|string|in:major,minor',
        ]);

        $subject = Subject::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'course_id' => $validated['course_id'],
            'year_level' => $validated['year_level'],
            'semester' => $validated['semester'],
            'subject_type' => $validated['subject_type'],
            // Teacher assignment is intentionally done by Dean/assignment flow, not Admin create form.
            'teacher_id' => null,
            'description' => null,
        ]);

        $this->logAction('subject_created', $subject, "Subject created: {$subject->code} - {$subject->name}");

        return redirect()->route('admin.dashboard', ['section' => 'subjects'])
            ->with('status', 'Subject created successfully!');
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:subjects,code,' . $subject->id,
            'name' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:users,id',
            'year_level' => 'required|integer|min:1|max:4',
            'semester' => 'required|string|in:1st Semester,2nd Semester,Summer',
            'subject_type' => 'required|string|in:major,minor',
            'description' => 'nullable|string',
        ]);

        $oldValues = $subject->toArray();
        $subject->update($validated);
        $newValues = $subject->toArray();

        $this->logAction('subject_updated', $subject, "Subject updated: {$subject->code} - {$subject->name}", $oldValues, $newValues);

        return redirect()->route('admin.dashboard', ['section' => 'subjects'])
            ->with('status', 'Subject updated successfully!');
    }

    public function deleteSubject(Subject $subject)
    {
        $subjectCode = $subject->code;
        $subjectName = $subject->name;
        
        $this->logAction('subject_deleted', null, "Subject deleted: {$subjectCode} - {$subjectName}");
        
        $subject->delete();

        return redirect()->route('admin.dashboard', ['section' => 'subjects'])
            ->with('status', 'Subject deleted successfully!');
    }

    // Get subjects by course and year level (AJAX)
    public function getSubjectsByCourseAndYear(Request $request)
    {
        $courseId = $request->get('course_id');
        $yearLevel = $request->get('year_level');

        $subjects = Subject::where('course_id', $courseId)
            ->where('year_level', $yearLevel)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'semester']);

        return response()->json($subjects);
    }
}



