<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //
    public function index(){
        $courses = Course::all();
        return view('courses.subject_list' ,compact('courses'));
    }
    

    public function create()
    {
        return view('courses.subject_form');
    }

    public function store(Request $request)
    {
        try {
            Course::query()->create([
                'course_code'        => $request->courseCode,
                'name'          => $request->name,
                'description'         => $request->description,
                'credits'       => $request->credits,

                
            ]);

            return redirect()-> back();
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }
}


