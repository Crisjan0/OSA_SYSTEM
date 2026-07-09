<?php

namespace App\Http\Controllers;

use App\Exports\StudentExport;
use App\Imports\StudentImport;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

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

    public function show(Student $student)
    {
        $student->load('violationRecords');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_no' => 'required|string|max:255|unique:students,student_no,'.$student->id,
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

    public function import()
    {
        return view('students.import');
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $import = new StudentImport;
        Excel::import($import, $request->file('file'));

        $message = "Imported {$import->imported} student(s).";

        if (! empty($import->skipped)) {
            $count = count($import->skipped);
            $ids = implode(', ', array_slice($import->skipped, 0, 5));
            $more = $count > 5 ? ' and '.($count - 5).' more' : '';
            $message .= " Skipped {$count} duplicate(s): {$ids}{$more}.";
        }

        return redirect()->route('students.index')->with('success', $message);
    }

    public function export()
    {
        return Excel::download(new StudentExport, 'students.xlsx');
    }

    public function template()
    {
        return response()->streamDownload(function () {
            echo 'Student No.,Last Name,First Name,Middle Name,Program,Year Level,Section,Contact Number,Adviser'."\n";
            echo '2024-00001,Dela Cruz,Juan,Santos,BS Computer Science,3rd Year,A,09171234567,Prof. Reyes'."\n";
        }, 'student_import_template.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
