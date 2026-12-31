<?php

namespace App\Http\Controllers;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function login(){
        return view('login');
    }

    public function loginCheck(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check matching students (handles duplicate emails if any exist in dev DB)
        $students = Student::where('email', $request->email)->get();

        foreach ($students as $student) {
            $passwordMatches = Hash::check($request->password, $student->password);

            // Support legacy unhashed passwords in existing DB rows and upgrade them to a hash
            if (!$passwordMatches && Hash::info($student->password)['algoName'] === 'unknown' && hash_equals((string) $student->password, (string) $request->password)) {
                $student->password = $request->password;
                $student->save();
                $passwordMatches = true;
            }

            if ($passwordMatches) {
                Auth::guard('student')->login($student);
                $request->session()->regenerate();

                return redirect()->route('students.dashboard');
            }
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Invalid email or password.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}


