<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $students = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('student_no', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%")
                    ->orWhere('year_level', 'like', "%{$search}%")
                    ->orWhere('section', 'like', "%{$search}%")
                    ->orWhere('adviser', 'like', "%{$search}%");
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('students.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_no' => 'required|string|max:255|unique:students',
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'program' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'adviser' => 'nullable|string|max:255',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_no' => 'required|string|max:255|unique:students,student_no,' . $student->id,
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'program' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'contact_number' => 'nullable|string|max:255',
            'adviser' => 'nullable|string|max:255',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student removed successfully.');
    }

    public function violations(Student $student)
    {
        $student->load('violationRecords');
        $violations = $student->violationRecords()->latest()->get();
        return view('students.violations', compact('student', 'violations'));
    }
}
