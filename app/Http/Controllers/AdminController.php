<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        $studentCount = Student::count();
        $teacherCount = Teacher::count();
        $courseCount = Course::count();
        $recentStudents = Student::latest()->take(5)->get();

        return view('component.mainDasboard', compact(
            'studentCount',
            'teacherCount',
            'courseCount',
            'recentStudents'
        ));
    }

    public function about()
    {
        return view(view: 'about');
    }
}
