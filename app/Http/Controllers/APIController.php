<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class APIController extends Controller
{
    public function student_list(){
        $students = Student::all();
        return response()->json(students);
    }
}
