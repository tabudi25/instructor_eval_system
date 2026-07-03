<?php

namespace App\Http\Controllers;

use App\Services\StudentCurriculumSubjectsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role === 'student') {
                StudentCurriculumSubjectsService::syncFromCurriculum($user);
            }

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'guidance', 'hr' => redirect()->route('guidance.dashboard'),
                'dean' => redirect()->route('dean.dashboard'),
                'teacher' => redirect()->route('teacher.dashboard'),
                default => redirect()->route('student.dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}


