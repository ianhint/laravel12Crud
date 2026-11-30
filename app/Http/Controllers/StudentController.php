<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

use function Laravel\Prompts\title;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $data['students'] = Student::all();
        $data['title'] = "Student List";

        // $title = "Student List ";




        // return view("student.index");or
        // return view("student/index", [
        //      "title" => $title 
        // ]);

        //dd= dump and die
        // dd($data);

        return view('student.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        // 

        $student = new Student();
        $student->create([
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
        ]);

        return redirect('/students');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student, $id)
    {
        // dd($id);
        //return "Helllo!";
        $data = $student->find($id);
        //dd($data['id']);
        return view('student.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student, $id)
    {
        $std = $student->find($id);

        // dd($std);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'gender' => $request->gender,
        ];
        $std->update($data);
        return redirect('/students');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student, $id)


    {
        // dd($id);
        Student::findOrFail($id)->delete();
        // $student->delete();
        return redirect("/students");
    }
}
