<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\User;
use App\Models\Course;
use App\Models\Subject;
use App\Models\Question;
use App\Support\EvaluationReporting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\SystemSetting;
use App\Models\EvaluationSchedule;

class DeanDashboardController extends Controller
{
    public function index(Request $request)
    {
        return $this->overview($request);
    }

    public function overview(Request $request)
    {
        $data = $this->buildDeanPageData($request);

        return view('dean.overview', $data);
    }

    public function teachers(Request $request)
    {
        $data = $this->buildDeanPageData($request);

        return view('dean.teachers', $data);
    }

    /**
     * JSON list for the Assign Teacher modal (major = department only, minor = all teachers).
     */
    public function teachersAssignOptions(Request $request)
    {
        $dean = $this->requireDean();
        abort_unless(!empty($dean->course_id), 403);

        $scope = $request->get('scope', 'minor');
        if (!in_array($scope, ['major', 'minor'], true)) {
            $scope = 'minor';
        }

        $query = User::where('role', 'teacher')->orderBy('name');
        if ($scope === 'major') {
            $query->where('course_id', $dean->course_id);
        }

        $teachers = $query->get()->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'course_id' => $u->course_id,
            'role' => $u->role,
            'is_dean_self' => false,
        ])->values();

        // Dean can also assign subjects to themselves as instructor.
        $includeDean = true;
        if ($includeDean && !$teachers->contains(fn ($t) => (int) $t['id'] === (int) $dean->id)) {
            $teachers->push([
                'id' => $dean->id,
                'name' => $dean->name,
                'course_id' => $dean->course_id,
                'role' => 'dean',
                'is_dean_self' => true,
            ]);
            $teachers = $teachers->sortBy('name')->values();
        }

        return response()->json(['teachers' => $teachers]);
    }

    public function students(Request $request)
    {
        $data = $this->buildDeanPageData($request);

        return view('dean.students', $data);
    }

    public function activities(Request $request)
    {
        $data = $this->buildDeanPageData($request);

        return view('dean.activities', $data);
    }

    public function evaluations(Request $request)
    {
        $data = $this->buildDeanPageData($request);

        return view('dean.evaluations', $data);
    }

    /**
     * Department-level evaluation completion for the dean’s own department only (no per-student table).
     */
    public function evaluationMonitoring(Request $request)
    {
        $data = $this->buildDeanPageData($request);
        $dean = $data['dean'];
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id') : null;
        $monitoringByDepartment = [];

        $courseId = $dean->course_id;
        if ($courseId && empty($data['departmentError'])) {
            $course = Course::find($courseId);
            if ($course) {
                $scopedStudents = User::query()
                    ->where('role', 'student')
                    ->where(function ($q) {
                        $q->where('active', true)->orWhereNull('active');
                    })
                    ->where(function ($q) use ($courseId) {
                        $q->where('course_id', $courseId)
                            ->orWhereHas('subjects', function ($q2) use ($courseId) {
                                $q2->where('course_id', $courseId);
                            });
                    });

                $total = (clone $scopedStudents)->count();
                $done = (clone $scopedStudents)
                    ->whereHas('evaluations', function ($q) use ($activeCycleId, $hasCycleColumn) {
                        $q->where('submitted', true);
                        if ($hasCycleColumn && $activeCycleId) {
                            $q->where('cycle_id', $activeCycleId);
                        }
                    })
                    ->count();

                if ($total > 0) {
                    $monitoringByDepartment[] = [
                        'code' => $course->code,
                        'name' => $course->name,
                        'percent' => (int) round(($done / $total) * 100),
                        'completed' => $done,
                        'total' => $total,
                    ];
                }
            }
        }

        return view('dean.evaluation-monitoring', array_merge($data, [
            'pageTitle' => 'Evaluation Monitoring',
            'pageHeading' => 'Evaluation Monitoring',
            'activeNav' => 'evaluation-monitoring',
            'monitoringByDepartment' => $monitoringByDepartment,
        ]));
    }

    public function myAssignedSubjects(Request $request)
    {
        $data = $this->buildDeanPageData($request);
        $dean = $data['dean'];

        $query = Subject::query()
            ->with(['course'])
            ->where('teacher_id', $dean->id);

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($x) use ($q) {
                $x->where('code', 'like', '%' . $q . '%')
                    ->orWhere('name', 'like', '%' . $q . '%');
            });
        }

        if (Schema::hasColumn('subjects', 'subject_type') && $request->filled('subject_type')) {
            $subjectType = strtolower((string) $request->input('subject_type'));
            if (in_array($subjectType, ['major', 'minor'], true)) {
                $query->where('subject_type', $subjectType);
            }
        }

        $myAssignedSubjects = $query
            ->orderBy('course_id')
            ->orderBy('year_level')
            ->orderBy('semester')
            ->orderBy('code')
            ->paginate(10, ['*'], 'subjects_page')
            ->withQueryString();

        return view('dean.my-assigned-subjects', array_merge($data, [
            'pageTitle' => 'My Assigned Subjects',
            'pageHeading' => 'My Assigned Subjects',
            'activeNav' => 'my-assigned-subjects',
            'myAssignedSubjects' => $myAssignedSubjects,
        ]));
    }

    private function buildDeanPageData(Request $request): array
    {
        $perPage = 10;
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id') : null;
        $dean = $this->requireDean();
        $dean->loadMissing('course');
        $courseId = $dean->course_id;
        $department = $courseId ? ($dean->course ?? Course::find($courseId)) : null;

        if (!$courseId) {
            $emptyMajorPage = new LengthAwarePaginator([], 0, $perPage, 1, [
                'path' => $request->url(),
                'pageName' => 'major_page',
                'query' => $request->query(),
            ]);
            $emptyMinorPage = new LengthAwarePaginator([], 0, $perPage, 1, [
                'path' => $request->url(),
                'pageName' => 'minor_page',
                'query' => $request->query(),
            ]);

            return [
                'dean' => $dean,
                'department' => $department,
                'teachers' => $emptyMajorPage,
                'minorTeachersPaginated' => $emptyMinorPage,
                'departmentTeachersForFilter' => collect(),
                'deanTeacherPoolMajor' => [],
                'deanTeacherPoolMinor' => [],
                'teacherView' => 'major',
                'students' => collect(),
                'evaluations' => collect(),
                'recentActivities' => collect(),
                'deanEvaluationParticipationByYear' => [],
                'totalTeachers' => 0,
                'totalEvaluations' => 0,
                'pendingForwardCount' => 0,
                'teacherFilter' => null,
                'dateFrom' => null,
                'dateTo' => null,
                'departmentError' => 'Your dean account has no assigned department/course yet.',
                'deanStudentYearLevel' => null,
            ];
        }

        $departmentTeachersAll = User::where('role', 'teacher')
            ->where('course_id', $courseId)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'course_id', 'active']);

        $allTeachersForModal = User::where('role', 'teacher')
            ->orderBy('name')
            ->get();

        $teacherIds = $departmentTeachersAll->pluck('id')->all();

        $majorTeachersQuery = User::where('role', 'teacher')
            ->where('course_id', $courseId);
        if ($request->filled('major_q')) {
            $mq = trim((string) $request->input('major_q'));
            $majorTeachersQuery->where(function ($q) use ($mq) {
                $q->where('name', 'like', '%' . $mq . '%')
                    ->orWhere('email', 'like', '%' . $mq . '%');
            });
        }
        $teachers = $majorTeachersQuery->orderBy('name')
            ->paginate($perPage, ['*'], 'major_page')
            ->withQueryString();

        $minorTeachersQuery = User::query()
            ->selectRaw('users.*, courses.name as department_name, courses.code as department_code')
            ->leftJoin('courses', 'users.course_id', '=', 'courses.id')
            ->where('users.role', 'teacher');
        if ($request->filled('minor_q')) {
            $mnq = trim((string) $request->input('minor_q'));
            $like = '%' . $mnq . '%';
            $minorTeachersQuery->where(function ($q) use ($like) {
                $q->where('users.name', 'like', $like)
                    ->orWhere('users.email', 'like', $like)
                    ->orWhere('courses.name', 'like', $like)
                    ->orWhere('courses.code', 'like', $like);
            });
        }
        $minorTeachersPaginated = $minorTeachersQuery
            ->orderBy('users.name')
            ->paginate($perPage, ['*'], 'minor_page')
            ->withQueryString();

        $teacherView = $request->get('teacher_view', 'major');
        if (!in_array($teacherView, ['major', 'minor'], true)) {
            $teacherView = 'major';
        }

        $deanTeacherPoolMajor = $departmentTeachersAll->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'course_id' => $u->course_id,
            'role' => $u->role,
            'is_dean_self' => false,
        ])->values()->all();
        if (!collect($deanTeacherPoolMajor)->contains(fn ($t) => (int) $t['id'] === (int) $dean->id)) {
            $deanTeacherPoolMajor[] = [
                'id' => $dean->id,
                'name' => $dean->name,
                'course_id' => $dean->course_id,
                'role' => 'dean',
                'is_dean_self' => true,
            ];
        }

        $deanTeacherPoolMinor = $allTeachersForModal->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'course_id' => $u->course_id,
            'role' => $u->role,
            'is_dean_self' => false,
        ])->values()->all();
        if (!collect($deanTeacherPoolMinor)->contains(fn ($t) => (int) $t['id'] === (int) $dean->id)) {
            $deanTeacherPoolMinor[] = [
                'id' => $dean->id,
                'name' => $dean->name,
                'course_id' => $dean->course_id,
                'role' => 'dean',
                'is_dean_self' => true,
            ];
        }

        $deanStudentYearLevel = null;
        $yearParam = $request->input('year_level');
        if ($yearParam !== null && $yearParam !== '' && strtolower((string) $yearParam) !== 'all') {
            $yi = (int) $yearParam;
            if (in_array($yi, [1, 2, 3, 4], true)) {
                $deanStudentYearLevel = $yi;
            }
        }

        // Students in this dean's department/course (scope by course_id OR by enrolled subjects' course_id)
        $studentsQuery = User::where('role', 'student')
            ->where(function ($q) use ($courseId) {
                $q->where('course_id', $courseId)
                    ->orWhereHas('subjects', function ($q2) use ($courseId) {
                        $q2->where('course_id', $courseId);
                    });
            })
            ->when($deanStudentYearLevel !== null, function ($q) use ($deanStudentYearLevel) {
                $q->where('year_level', $deanStudentYearLevel);
            })
            ->with(['course', 'subjects.course'])
            ->orderBy('year_level')
            ->orderBy('name');

        $students = $studentsQuery
            ->paginate($perPage, ['*'], 'students_page')
            ->withQueryString();

        $teacherFilter = $request->get('teacher_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $evaluationsQuery = Evaluation::with(['teacher'])
            ->where('submitted', true)
            ->where('forwarded_to_dean', true)
            ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->whereIn('teacher_id', $teacherIds);

        if ($teacherFilter) {
            $evaluationsQuery->where('teacher_id', $teacherFilter);
        }
        if ($dateFrom) {
            $evaluationsQuery->whereDate('updated_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $evaluationsQuery->whereDate('updated_at', '<=', $dateTo);
        }

        $evaluations = (clone $evaluationsQuery)
            ->orderBy('updated_at', 'desc')
            ->paginate($perPage, ['*'], 'evaluations_page')
            ->withQueryString();

        $recentActivities = Evaluation::with(['teacher'])
            ->where('submitted', true)
            ->where('forwarded_to_dean', true)
            ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->whereIn('teacher_id', $teacherIds)
            ->orderBy('updated_at', 'desc')
            ->paginate($perPage, ['*'], 'activities_page')
            ->withQueryString();

        $deanEvaluationParticipationByYear = EvaluationReporting::participationByYearLevelForTeacherCourse((int) $courseId);

        $totalTeachers = $departmentTeachersAll->count();
        $totalEvaluations = Evaluation::where('submitted', true)
            ->where('forwarded_to_dean', true)
            ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->whereIn('teacher_id', $teacherIds)
            ->count();
        $pendingForwardCount = Evaluation::where('submitted', true)
            ->where('forwarded_to_dean', true)
            ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->whereIn('teacher_id', $teacherIds)
            ->where(function ($q) {
                $q->whereNull('sent_to_teacher')->orWhere('sent_to_teacher', false);
            })
            ->count();

        return [
            'dean' => $dean,
            'department' => $department,
            'teachers' => $teachers,
            'minorTeachersPaginated' => $minorTeachersPaginated,
            'departmentTeachersForFilter' => $departmentTeachersAll,
            'deanTeacherPoolMajor' => $deanTeacherPoolMajor,
            'deanTeacherPoolMinor' => $deanTeacherPoolMinor,
            'teacherView' => $teacherView,
            'students' => $students,
            'evaluations' => $evaluations,
            'recentActivities' => $recentActivities,
            'deanEvaluationParticipationByYear' => $deanEvaluationParticipationByYear,
            'totalTeachers' => $totalTeachers,
            'totalEvaluations' => $totalEvaluations,
            'pendingForwardCount' => $pendingForwardCount,
            'teacherFilter' => $teacherFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'departmentError' => null,
            'deanStudentYearLevel' => $deanStudentYearLevel,
        ];
    }

    public function storeTeacher(Request $request)
    {
        $dean = $this->requireDean();
        if (!$dean->course_id) {
            return back()->with('error', 'No department assigned to your dean account.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'teacher',
            'course_id' => $dean->course_id,
            'active' => true,
        ]);

        return back()->with('status', 'Teacher added in your department successfully.');
    }

    public function updateTeacher(Request $request, User $teacher)
    {
        $dean = $this->requireDean();
        $this->ensureTeacherInDepartment($teacher, $dean->course_id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->id,
            'password' => 'nullable|string|min:6',
            'active' => 'nullable|boolean',
        ]);

        $teacher->name = $validated['name'];
        $teacher->email = $validated['email'];
        $teacher->active = $request->has('active');
        if (!empty($validated['password'])) {
            $teacher->password = Hash::make($validated['password']);
        }
        $teacher->save();

        return back()->with('status', 'Teacher updated successfully.');
    }

    public function deleteTeacher(User $teacher)
    {
        $dean = $this->requireDean();
        $this->ensureTeacherInDepartment($teacher, $dean->course_id);
        $teacher->delete();

        return back()->with('status', 'Teacher deleted successfully.');
    }

    public function forwardEvaluation(Evaluation $evaluation)
    {
        if (!SystemSetting::get('evaluation_results_forwarded_to_deans', false)) {
            return back()->with('error', 'Admin has not forwarded evaluation results to Deans yet.');
        }

        $dean = $this->requireDean();
        $this->ensureEvaluationInDepartment($evaluation, $dean->course_id);

        $evaluation->sent_to_teacher = true;
        $evaluation->forwarded_to_teacher = true;
        $evaluation->sent_at = now();
        $evaluation->sent_by_dean_id = $dean->id;
        $evaluation->save();

        return back()->with('status', 'Evaluation forwarded to teacher.');
    }

    public function forwardBulk(Request $request)
    {
        if (!SystemSetting::get('evaluation_results_forwarded_to_deans', false)) {
            return back()->with('error', 'Admin has not forwarded evaluation results to Deans yet.');
        }

        $dean = $this->requireDean();
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id') : null;
        $courseId = $dean->course_id;
        if (!$courseId) {
            return back()->with('error', 'No department assigned to your dean account.');
        }

        $teacherIds = User::where('role', 'teacher')
            ->where('course_id', $courseId)
            ->pluck('id')
            ->all();

        $query = Evaluation::where('submitted', true)
            ->where('forwarded_to_dean', true)
            ->when($hasCycleColumn && $activeCycleId, function ($q) use ($activeCycleId) {
                $q->where('cycle_id', $activeCycleId);
            })
            ->whereIn('teacher_id', $teacherIds)
            ->where(function ($q) {
                $q->whereNull('sent_to_teacher')->orWhere('sent_to_teacher', false);
            });

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('updated_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('updated_at', '<=', $request->date_to);
        }

        $updated = $query->update([
            'sent_to_teacher' => true,
            'forwarded_to_teacher' => true,
            'sent_at' => now(),
            'sent_by_dean_id' => $dean->id,
        ]);

        return back()->with('status', $updated . ' evaluation(s) forwarded to teachers.');
    }

    public function viewEvaluation(Evaluation $evaluation)
    {
        $dean = $this->requireDean();
        $hasCycleColumn = Schema::hasColumn('evaluations', 'cycle_id');
        $activeCycleId = $hasCycleColumn ? EvaluationSchedule::query()->where('is_active', true)->latest('id')->value('id') : null;
        $this->ensureEvaluationInDepartment($evaluation, $dean->course_id);
        if ($hasCycleColumn && $activeCycleId && (int) $evaluation->cycle_id !== (int) $activeCycleId) {
            abort(404, 'Evaluation not found for active cycle.');
        }
        abort_unless($evaluation->submitted && $evaluation->forwarded_to_dean, 403, 'Evaluation not available.');

        $evaluation->loadMissing(['teacher.course']);
        $questions = Question::all()->keyBy('id');

        $answerRows = [];
        foreach (($evaluation->answers ?? []) as $questionId => $rating) {
            if (isset($questions[$questionId])) {
                $answerRows[] = [
                    'question' => $questions[$questionId]->text,
                    'rating' => (int) $rating,
                    'label' => $this->formatRatingLabel((int) $rating),
                ];
            }
        }

        $teacherId = (int) $evaluation->teacher_id;

        // All anonymous written comments for this instructor (same teacher_id), visible to the dean.
        // Not scoped to this evaluation row only — other submissions may carry the text.
        $teacherWrittenComments = Evaluation::query()
            ->where('teacher_id', $teacherId)
            ->when($hasCycleColumn && $activeCycleId, function ($query) use ($activeCycleId) {
                $query->where('cycle_id', $activeCycleId);
            })
            ->where('submitted', true)
            ->where('forwarded_to_dean', true)
            ->whereNotNull('comments')
            ->where('comments', '!=', '')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get(['comments', 'created_at', 'updated_at'])
            ->map(function (Evaluation $row) {
                $text = trim((string) $row->comments);
                if ($text === '') {
                    return null;
                }
                $at = $row->created_at ?? $row->updated_at;

                return [
                    'text' => $text,
                    'date' => $at ? $at->format('M d, Y H:i') : '',
                ];
            })
            ->filter()
            ->values()
            ->all();

        return view('dean.evaluation-view', [
            'dean' => $dean,
            'department' => $dean->course,
            'pageTitle' => 'Evaluation Result',
            'pageHeading' => 'Evaluation Result',
            'activeNav' => 'evaluations',
            'evaluation' => $evaluation,
            'answerRows' => $answerRows,
            'teacherWrittenComments' => $teacherWrittenComments,
        ]);
    }

    private function requireDean(): User
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'dean', 403, 'Dean access only.');
        return $user;
    }

    private function ensureTeacherInDepartment(User $teacher, ?int $courseId): void
    {
        abort_unless($teacher->role === 'teacher' && $teacher->course_id === $courseId, 403, 'Unauthorized teacher access.');
    }

    private function ensureEvaluationInDepartment(Evaluation $evaluation, ?int $courseId): void
    {
        $evaluation->loadMissing('teacher');
        abort_unless($evaluation->teacher && $evaluation->teacher->course_id === $courseId, 403, 'Unauthorized evaluation access.');
    }

    public function getSubjectsByCourseAndYear(Request $request)
    {
        $dean = $this->requireDean();
        abort_unless(!empty($dean->course_id), 403, 'Dean has no assigned department/course.');

        $yearLevel = $request->get('year_level');
        $yearLevel = is_numeric($yearLevel) ? (int)$yearLevel : null;
        abort_unless(in_array($yearLevel, [1, 2, 3, 4], true), 422, 'Invalid year level.');

        $semester = $request->get('semester');
        // Accept numeric values too, just in case the frontend sends "1"/"2".
        if ($semester === '1' || $semester === 1) {
            $semester = '1st Semester';
        } elseif ($semester === '2' || $semester === 2) {
            $semester = '2nd Semester';
        }
        abort_unless(in_array($semester, ['1st Semester', '2nd Semester'], true), 422, 'Invalid semester.');

        $subjectColumns = ['id', 'code', 'name', 'semester', 'teacher_id'];
        if (Schema::hasColumn('subjects', 'subject_type')) {
            $subjectColumns[] = 'subject_type';
        }

        $subjects = Subject::where('course_id', $dean->course_id)
            ->where('year_level', $yearLevel)
            ->where('semester', $semester)
            ->orderBy('code')
            ->get($subjectColumns)
            ->map(function ($subject) {
                if (!isset($subject->subject_type)) {
                    $subject->subject_type = 'major';
                }

                return $subject;
            });

        return response()->json($subjects);
    }

    public function assignStudentSubjects(Request $request)
    {
        $dean = $this->requireDean();
        abort_unless(!empty($dean->course_id), 403, 'Dean has no assigned department/course.');

        $validated = $request->validate([
            'student_id' => 'required|exists:users,id',
            'year_level' => 'required|integer|min:1|max:4',
            'semester' => 'required|string|in:1st Semester,2nd Semester',
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'integer',
        ]);

        $student = User::where('role', 'student')->findOrFail($validated['student_id']);
        $this->ensureStudentInDepartment($student, $dean->course_id);

        $subjectIds = $validated['subject_ids'] ?? [];

        $subjects = Subject::whereIn('id', $subjectIds)
            ->where('course_id', $dean->course_id)
            ->where('year_level', $validated['year_level'])
            ->where('semester', $validated['semester'])
            ->get()
            ->keyBy('id');

        if (!empty($subjectIds)) {
            abort_unless($subjects->count() === count($subjectIds), 422, 'Some selected subjects are not in your department/year level.');
        }

        // Update student's year + course (scoped to dean department)
        $student->course_id = $dean->course_id;
        $student->year_level = $validated['year_level'];
        $student->save();

        $subjectData = [];
        foreach ($subjectIds as $sid) {
            if (isset($subjects[$sid])) {
                // Pivot semester is the one dean selected, to keep consistent.
                $subjectData[$sid] = ['semester' => $validated['semester']];
            }
        }

        $student->subjects()->sync($subjectData);

        return back()->with('status', 'Student subjects assigned successfully.');
    }

    public function assignTeacherToSubjects(Request $request)
    {
        $dean = $this->requireDean();
        abort_unless(!empty($dean->course_id), 403, 'Dean has no assigned department/course.');

        $validated = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'subject_ids' => 'required|array|min:1',
            'subject_ids.*' => 'integer|exists:subjects,id',
        ]);

        $teacher = User::whereIn('role', ['teacher', 'dean'])->findOrFail($validated['teacher_id']);
        if ($teacher->role === 'dean' && (int) $teacher->id !== (int) $dean->id) {
            abort(403, 'You can only assign yourself when selecting a dean account.');
        }

        $subjectIds = array_values(array_unique($validated['subject_ids']));

        $subjectColumns = ['id'];
        if (Schema::hasColumn('subjects', 'subject_type')) {
            $subjectColumns[] = 'subject_type';
        }

        $subjects = Subject::whereIn('id', $subjectIds)
            ->where('course_id', $dean->course_id)
            ->get($subjectColumns);

        abort_unless($subjects->count() === count($subjectIds), 422, 'Some selected subjects are not in your department.');

        $hasMajorSubject = $subjects->contains(function ($subject) {
            return ($subject->subject_type ?? 'major') === 'major';
        });
        if ($hasMajorSubject && (int) $teacher->course_id !== (int) $dean->course_id) {
            return back()->with('error', 'Major subjects can only be assigned to teachers in your department.');
        }

        Subject::whereIn('id', $subjectIds)->update([
            'teacher_id' => $teacher->id,
        ]);

        return back()->with('status', 'Teacher assigned to subjects successfully.');
    }

    public function getSubjectsForTeacher(User $teacher)
    {
        $dean = $this->requireDean();
        abort_unless(!empty($dean->course_id), 403, 'Dean has no assigned department/course.');
        abort_unless($teacher->role === 'teacher', 403, 'Invalid teacher.');

        $cols = ['id', 'code', 'name', 'year_level', 'semester'];
        if (Schema::hasColumn('subjects', 'subject_type')) {
            $cols[] = 'subject_type';
        }

        $inDepartment = (int) $teacher->course_id === (int) $dean->course_id;

        if ($inDepartment) {
            $subjects = Subject::where('teacher_id', $teacher->id)
                ->where(function ($q) use ($dean) {
                    $q->where('course_id', $dean->course_id);
                    if (Schema::hasColumn('subjects', 'subject_type')) {
                        $q->orWhere('subject_type', 'minor');
                    }
                })
                ->orderBy('year_level')
                ->orderBy('semester')
                ->get($cols);
        } else {
            $subjects = Subject::where('teacher_id', $teacher->id)
                ->orderBy('year_level')
                ->orderBy('semester')
                ->get($cols);
        }

        return response()->json([
            'subjects' => $subjects,
        ]);
    }

    private function ensureStudentInDepartment(User $student, ?int $courseId): void
    {
        $studentCourseOk = $student->course_id && (int)$student->course_id === (int)$courseId;
        $studentHasSubjectCourseOk = $student->subjects()->where('course_id', $courseId)->exists();
        abort_unless($studentCourseOk || $studentHasSubjectCourseOk, 403, 'Unauthorized student access.');
    }

    private function formatRatingLabel(int $rating): string
    {
        return match ($rating) {
            1 => 'Poor',
            2 => 'Fair',
            3 => 'Good',
            4 => 'Very Good',
            5 => 'Excellent',
            default => (string) $rating,
        };
    }
}

