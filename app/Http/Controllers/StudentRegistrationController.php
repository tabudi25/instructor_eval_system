<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Services\StudentCurriculumSubjectsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class StudentRegistrationController extends Controller
{
    public function showForm()
    {
        try {
            $courses = Course::orderBy('code')->get();
        } catch (\Exception $e) {
            // If courses table doesn't exist or there's an error, use empty array
            $courses = collect([]);
        }
        return view('auth.register-student', compact('courses'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'course_id' => ['required', 'exists:courses,id'],
            'year_level' => ['required', 'integer', 'min:1', 'max:4'],
        ]);

        $student = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'student',
            'course_id' => $data['course_id'],
            'year_level' => $data['year_level'],
        ]);

        StudentCurriculumSubjectsService::syncFromCurriculum($student);

        Auth::login($student);

        return redirect()->route('student.dashboard');
    }
}


