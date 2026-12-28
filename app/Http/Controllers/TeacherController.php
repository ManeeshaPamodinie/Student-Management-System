<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    //
    public function index(){
        $teachers = Teacher::all();
        return view('teachers.teacher_list' ,compact('teachers'));
    }
    

    public function create()
    {
        return view('teachers.teacher_form');
    }

    public function store(Request $request)
    {
        try {
            Teacher::query()->create([
                
                'name'          => $request->name,
                'email'         => $request->email,
                'nic'         => $request->nic,
                'address'       => $request->address,
                'qualification' => $request->qualification,
                'phone_no'       => $request->phone,
                'password'       => $request->password,
                
            ]);

            return redirect()-> back();
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }

    public function edit($id){
        $teacher = Teacher::query()
            ->where('id', $id)
            -> first();
        return view('teachers.teacher_update_form', compact('teacher'));

    }

    public function update(Request $request)
    {
        try {
            Teacher::query()
                ->where('id', $request->id)
                ->update([
                'name'          => $request->name,
                'email'         => $request->email,
                'nic'         => $request->nic,
                'address'       => $request->address,
                'qualification' => $request->qualification,
                'phone_no'       => $request->phone,
                'password'       => $request->password,
                
                ]);
                

            return redirect()-> route('teacher.list');
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }


    public function delete($id){
        try{
            Teacher::query()
                ->where('id', $id)
                ->delete();

            return redirect()->route('teacher.list');

        }
        catch(\Exception $e){
            return $e;
        }


    }

}
