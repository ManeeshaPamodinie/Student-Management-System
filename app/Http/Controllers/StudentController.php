<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{


    public function dashboard()
    {
        return view('students.dashboard');
    }

    public function index(Request $request){
        $search = $request->input('search');
        $students = Student::query()
            ->when($search, function ($query, $search) {
            $query->where('reg_no', 'LIKE', "%{$search}%")
                  ->orwhere('name', 'LIKE', "%{$search}%");
            })
            ->get();
            
        return view('students.student_list' ,compact('students'));
    }
    

    public function create()
    {
        return view('students.student_form');
    }

    public function store(Request $request)
    {
        try {

            $imagePath = ImageUpload::uploadImage($request ->file('image'), 'student/profile');
            Student::query()->create([

                'reg_no'        => $request->register_no,
                'name'          => $request->name,
                'email'         => $request->email,
                'address'       => $request->address,
                'DOB'           => $request->dob,
                'phone_no'       => $request->phone,
                'password'       => Hash::make($request->password),
                'image'       => $imagePath,
                
            ]);

            return redirect()-> route('student.list')->with('success', 'Student registered successfully!');
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }

    public function edit($id){
        $student = Student::query()
            ->where('id', $id)
            -> first();//>get() - returns a Collection, Laravel expects you to loop over $student with @foreach (or access $student[0]->name) instead of reading $student->name directly; //first() - this also can use , this only get one unique raw
        return view('students.student_update_form', compact('student'));

    }

        public function update(Request $request)
    {
        try {
            Student::query()
                ->where('id', $request->id)
                ->update([
                    'reg_no'        => $request->register_no,
                    'name'          => $request->name,
                    'email'         => $request->email,
                    'address'       => $request->address,
                    'DOB'           => $request->dob,
                    'phone_no'       => $request->phone,
                    'password'       => Hash::make($request->password),
                ]);
                

            return redirect()-> route('student.list')->with('success', 'Student update successfully!');
        }catch(\Exception $e){
            return $e->getMessage();
        }
    }

    public function delete($id){
        try{
            Student::query()
                ->where('id', $id)
                ->delete();

            return redirect()->route('student.list')->with('success', 'Student delete successfully!');

        }
        catch(\Exception $e){
            return $e;
        }


    }

    
}