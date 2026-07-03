<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\GuidanceDashboardController;
use App\Http\Controllers\DeanDashboardController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\StudentRegistrationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
})->name('home');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Student registration only
Route::get('/register', [StudentRegistrationController::class, 'showForm'])->name('register');
Route::post('/register', [StudentRegistrationController::class, 'register'])->name('register.post');

// Dashboards (protected)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Admin management routes
    Route::post('/admin/users', [AdminDashboardController::class, 'storeUser'])->name('admin.users.store');
    Route::post('/admin/teachers', [AdminDashboardController::class, 'storeTeacher'])->name('admin.teachers.store');
    Route::put('/admin/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/admin/users/{user}/toggle', [AdminDashboardController::class, 'toggleUserStatus'])->name('admin.users.toggle');
    Route::delete('/admin/users/{user}', [AdminDashboardController::class, 'deleteUser'])->name('admin.users.delete');
    
    Route::post('/admin/questions', [AdminDashboardController::class, 'storeQuestion'])->name('admin.questions.store');
    Route::put('/admin/questions/{question}', [AdminDashboardController::class, 'updateQuestion'])->name('admin.questions.update');
    Route::post('/admin/questions/{question}/toggle', [AdminDashboardController::class, 'toggleQuestion'])->name('admin.questions.toggle');
    Route::delete('/admin/questions/{question}', [AdminDashboardController::class, 'deleteQuestion'])->name('admin.questions.delete');
    
    Route::get('/comments/{instructorId}', [EvaluationController::class, 'getComments'])->name('admin.evaluations.instructor-comments');
    Route::get('/admin/evaluations/{evaluation}', [AdminDashboardController::class, 'viewEvaluation'])->name('admin.evaluations.view');
    Route::get('/admin/evaluations/course/{course}', [AdminDashboardController::class, 'getCourseEvaluations'])->name('admin.evaluations.course');
    
    // Admin Advanced Features
    Route::post('/admin/users/{user}/reset-password', [AdminDashboardController::class, 'resetPassword'])->name('admin.users.reset-password');
    Route::post('/admin/users/{user}/lock', [AdminDashboardController::class, 'lockAccount'])->name('admin.users.lock');
    Route::post('/admin/users/{user}/unlock', [AdminDashboardController::class, 'unlockAccount'])->name('admin.users.unlock');
    Route::post('/admin/system-settings', [AdminDashboardController::class, 'updateSystemSettings'])->name('admin.system-settings.update');
    Route::post('/admin/evaluations/stop', [AdminDashboardController::class, 'stopEvaluation'])->name('admin.evaluations.stop');
    Route::post('/admin/evaluations/forward-to-deans', [AdminDashboardController::class, 'forwardEvaluationsToDeans'])->name('admin.evaluations.forward-deans');
    Route::get('/admin/audit-logs', [AdminDashboardController::class, 'auditLogs'])->name('admin.audit-logs');
    Route::get('/admin/export-report', [AdminDashboardController::class, 'exportReport'])->name('admin.export-report');
    
    // Admin Subjects Management
    Route::post('/admin/subjects', [AdminDashboardController::class, 'storeSubject'])->name('admin.subjects.store');
    Route::put('/admin/subjects/{subject}', [AdminDashboardController::class, 'updateSubject'])->name('admin.subjects.update');
    Route::delete('/admin/subjects/{subject}', [AdminDashboardController::class, 'deleteSubject'])->name('admin.subjects.delete');
    Route::get('/admin/subjects/by-course-year', [AdminDashboardController::class, 'getSubjectsByCourseAndYear'])->name('admin.subjects.by-course-year');
    
    Route::get('/guidance/dashboard', [GuidanceDashboardController::class, 'index'])->name('guidance.dashboard');
    Route::get('/guidance/evaluation-monitoring', [GuidanceDashboardController::class, 'evaluationMonitoring'])->name('guidance.evaluation-monitoring');
    Route::get('/guidance/teacher-performance', [GuidanceDashboardController::class, 'teacherPerformance'])->name('guidance.teacher-performance');
    Route::post('/guidance/forward-all', [GuidanceDashboardController::class, 'forwardAll'])->name('guidance.forward-all');
    Route::get('/guidance/teacher/{teacher}/details', [GuidanceDashboardController::class, 'getTeacherDetails'])->name('guidance.teacher.details');
    Route::get('/guidance/evaluation/{evaluation}/details', [GuidanceDashboardController::class, 'getEvaluationDetails'])->name('guidance.evaluation.details');
    Route::get('/guidance/teacher/{teacher}/report', [GuidanceDashboardController::class, 'generateReport'])->name('guidance.teacher.report');
    
    // Guidance Question Management Routes
    Route::post('/guidance/questions', [GuidanceDashboardController::class, 'storeQuestion'])->name('guidance.questions.store');
    Route::put('/guidance/questions/{question}', [GuidanceDashboardController::class, 'updateQuestion'])->name('guidance.questions.update');
    Route::post('/guidance/questions/{question}/toggle', [GuidanceDashboardController::class, 'toggleQuestion'])->name('guidance.questions.toggle');
    Route::delete('/guidance/questions/{question}', [GuidanceDashboardController::class, 'deleteQuestion'])->name('guidance.questions.delete');
    Route::post('/guidance/questions/{question}/forward', [GuidanceDashboardController::class, 'forwardQuestion'])->name('guidance.questions.forward');
    Route::post('/guidance/questions/forward-all', [GuidanceDashboardController::class, 'forwardAllQuestions'])->name('guidance.questions.forward-all');
    Route::post('/guidance/evaluations/forward-to-admin', [GuidanceDashboardController::class, 'forwardEvaluationsToAdmin'])->name('guidance.evaluations.forward-admin');
    
    // Legacy HR routes for backward compatibility
    Route::get('/hr/dashboard', [GuidanceDashboardController::class, 'index'])->name('hr.dashboard');
    Route::get('/hr/teacher/{teacher}/details', [GuidanceDashboardController::class, 'getTeacherDetails'])->name('hr.teacher.details');
    Route::get('/hr/evaluation/{evaluation}/details', [GuidanceDashboardController::class, 'getEvaluationDetails'])->name('hr.evaluation.details');
    Route::get('/hr/teacher/{teacher}/report', [GuidanceDashboardController::class, 'generateReport'])->name('hr.teacher.report');
    Route::post('/hr/questions', [GuidanceDashboardController::class, 'storeQuestion'])->name('hr.questions.store');
    Route::put('/hr/questions/{question}', [GuidanceDashboardController::class, 'updateQuestion'])->name('hr.questions.update');
    Route::post('/hr/questions/{question}/toggle', [GuidanceDashboardController::class, 'toggleQuestion'])->name('hr.questions.toggle');
    Route::delete('/hr/questions/{question}', [GuidanceDashboardController::class, 'deleteQuestion'])->name('hr.questions.delete');
    
    Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'dashboard'])->name('teacher.dashboard');
    Route::get('/teacher/subjects', [TeacherDashboardController::class, 'subjects'])->name('teacher.subjects');
    Route::get('/teacher/evaluations', [TeacherDashboardController::class, 'evaluations'])->name('teacher.evaluations');
    Route::get('/teacher/evaluation/{evaluation}/details', [TeacherDashboardController::class, 'getEvaluationDetails'])->name('teacher.evaluation.details');

    // Dean Dashboard (department-scoped)
    Route::get('/dean/dashboard', [DeanDashboardController::class, 'overview'])->name('dean.dashboard');
    Route::get('/dean/overview', [DeanDashboardController::class, 'overview'])->name('dean.overview');
    Route::get('/dean/teachers', [DeanDashboardController::class, 'teachers'])->name('dean.teachers');
    Route::get('/dean/students', [DeanDashboardController::class, 'students'])->name('dean.students');
    Route::get('/dean/activities', [DeanDashboardController::class, 'activities'])->name('dean.activities');
    Route::get('/dean/evaluations', [DeanDashboardController::class, 'evaluations'])->name('dean.evaluations');
    Route::get('/dean/evaluation-monitoring', [DeanDashboardController::class, 'evaluationMonitoring'])->name('dean.evaluation-monitoring');
    Route::get('/dean/my-assigned-subjects', [DeanDashboardController::class, 'myAssignedSubjects'])->name('dean.my-assigned-subjects');
    Route::post('/dean/teachers', [DeanDashboardController::class, 'storeTeacher'])->name('dean.teachers.store');
    Route::put('/dean/teachers/{teacher}', [DeanDashboardController::class, 'updateTeacher'])->name('dean.teachers.update');
    Route::delete('/dean/teachers/{teacher}', [DeanDashboardController::class, 'deleteTeacher'])->name('dean.teachers.delete');
    Route::get('/dean/evaluations/{evaluation}', [DeanDashboardController::class, 'viewEvaluation'])->name('dean.evaluations.view');
    Route::post('/dean/evaluations/{evaluation}/forward', [DeanDashboardController::class, 'forwardEvaluation'])->name('dean.evaluations.forward');
    Route::post('/dean/evaluations/forward-bulk', [DeanDashboardController::class, 'forwardBulk'])->name('dean.evaluations.forward-bulk');

    // Dean: assign student subjects by year level (department scoped)
    Route::get('/dean/subjects/by-course-year', [DeanDashboardController::class, 'getSubjectsByCourseAndYear'])->name('dean.subjects.by-course-year');
    Route::post('/dean/students/assign-subjects', [DeanDashboardController::class, 'assignStudentSubjects'])->name('dean.students.assign-subjects');

    // Dean: assign teacher to subjects (department scoped)
    Route::post('/dean/subjects/assign-teacher', [DeanDashboardController::class, 'assignTeacherToSubjects'])->name('dean.subjects.assign-teacher');
    Route::get('/dean/teachers/assign-options', [DeanDashboardController::class, 'teachersAssignOptions'])->name('dean.teachers.assign-options');
    Route::get('/dean/teachers/{teacher}/subjects', [DeanDashboardController::class, 'getSubjectsForTeacher'])->name('dean.teachers.subjects');
    
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');

    // Student evaluation flow - specific routes must come before parameterized routes
    Route::post('/evaluate/bulk', [EvaluationController::class, 'submitBulk'])->name('evaluation.submit.bulk');
    Route::get('/evaluate/{teacher}', [EvaluationController::class, 'showForm'])->name('evaluation.form');
    Route::post('/evaluate/{teacher}', [EvaluationController::class, 'submit'])->name('evaluation.submit');
})
;
