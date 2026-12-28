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

    public function edit($id){
        $course = Course::query()
            ->where('id', $id)
            -> first();
        return view('courses.course_update_form', compact('course'));

    }

    public function update(Request $request)
    {
        try {
            Course::query()
                ->where('id', $request->id)
                ->update([
                'course_code'        => $request->courseCode,
                'name'          => $request->name,
                'description'         => $request->description,
                'credits'       => $request->credits,
                
                ]);
                

            return redirect()-> route('course.list');
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }


    public function delete($id){
        try{
            Course::query()
                ->where('id', $id)
                ->delete();

            return redirect()->route('course.list');

        }
        catch(\Exception $e){
            return $e;
        }


    }

}


