<?php

namespace App\Http\Controllers;

use App\Models\Models\Student;
use App\Models\Models\Section;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('section')->orderBy('last_name')->paginate(10);
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $sections = Section::orderBy('name')->pluck('name','id');
        return view('students.create', compact('sections'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:255'],
            'last_name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:students,email'],
            'section_id' => ['required','exists:sections,id'],
        ]);

        Student::create($validated);
        return redirect()->route('students.index')->with('success','Student created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student->load('section');
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $sections = Section::orderBy('name')->pluck('name','id');
        return view('students.edit', compact('student','sections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:255'],
            'last_name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:students,email,'.$student->id],
            'section_id' => ['required','exists:sections,id'],
        ]);

        $student->update($validated);
        return redirect()->route('students.index')->with('success','Student updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success','Student deleted');
    }
}
