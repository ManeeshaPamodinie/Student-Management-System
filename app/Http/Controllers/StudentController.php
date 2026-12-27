<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{

    public function index(){
        $students = Student::all();
        return view('students.student_list' ,compact('students'));
    }
    

    public function create()
    {
        return view('students.student_form');
    }

    public function store(Request $request)
    {
        try {
            Student::query()->create([
                'reg_no'        => $request->register_no,
                'name'          => $request->name,
                'email'         => $request->email,
                'address'       => $request->address,
                'DOB'           => $request->dob,
                'phone_no'       => $request->phone,
                'password'       => $request->password,
                
            ]);

            return redirect()-> back();
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }
}