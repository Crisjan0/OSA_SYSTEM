<?php

namespace App\Http\Controllers;

use App\Models\OffenseMatrix;
use App\Models\SanctionMonitoring;
use App\Models\Student;
use App\Models\ViolationRecord;
use Illuminate\Http\Request;

class ViolationRecordController extends Controller
{
    private function getOffenseNumberAndSanction(Student $student, string $category, string $type): array
    {
        $previousCount = ViolationRecord::where('student_id', $student->id)
            ->where('violation_category', $category)
            ->where('violation_type', $type)
            ->count();

        $offenseNumber = $previousCount + 1;
        if ($offenseNumber > 5) {
            $offenseNumber = 6;
        }

        $offenseLabel = match ($offenseNumber) {
            1 => '1st',
            2 => '2nd',
            3 => '3rd',
            4 => '4th',
            5 => '5th',
            default => '5th+',
        };

        $matrix = OffenseMatrix::where('category', $category)
            ->where('type', $type)
            ->where('offense_number', $offenseLabel)
            ->first();

        $sanction = $matrix ? $matrix->sanction : 'Refer to Student Affairs Office';

        return [$offenseLabel, $sanction];
    }

    private function generateCaseNo(): string
    {
        $year = date('Y');
        $last = ViolationRecord::whereYear('created_at', $year)->count();

        return 'VR-'.$year.'-'.str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }

    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $records = ViolationRecord::query()
            ->with('student')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('case_no', 'like', "%{$search}%")
                    ->orWhere('specific_violation', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhere('current_offense_number', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($q) use ($search) {
                        $q->where('last_name', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('student_no', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(15)
            ->appends(['search' => $search]);

        return view('violations.index', compact('records', 'search'));
    }

    public function create(Request $request)
    {
        $students = Student::orderBy('last_name')->get();
        $selectedStudentId = $request->integer('student_id');

        return view('violations.create', compact('students', 'selectedStudentId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date_reported' => 'required|date',
            'date_of_incident' => 'required|date',
            'reporting_personnel' => 'required|string|max:255',
            'office' => 'required|string|max:255',
            'violation_category' => 'required|in:Academic,College',
            'violation_type' => 'required|in:Minor,Major',
            'specific_violation' => 'required|string|max:500',
            'incident_details' => 'required|string',
            'evidence_attached' => 'boolean',
            'witness' => 'nullable|string|max:255',
            'hearing_schedule' => 'nullable|date',
            'decision' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $student = Student::findOrFail($validated['student_id']);
        [$offenseLabel, $sanction] = $this->getOffenseNumberAndSanction($student, $validated['violation_category'], $validated['violation_type']);

        $validated['current_offense_number'] = $offenseLabel;
        $validated['assigned_sanction'] = $sanction;
        $validated['case_no'] = $this->generateCaseNo();
        $validated['evidence_attached'] = $request->has('evidence_attached');

        $record = ViolationRecord::create($validated);

        SanctionMonitoring::create([
            'student_id' => $student->id,
            'violation_record_id' => $record->id,
            'violation' => $validated['specific_violation'],
            'offense_number' => $offenseLabel,
            'sanction' => $sanction,
            'start_date' => $validated['date_reported'],
            'completion_status' => 'Pending',
        ]);

        return redirect()->route('violations.index')->with('success', 'Violation record created successfully. Sanction auto-assigned: '.$sanction);
    }

    public function show(ViolationRecord $violation)
    {
        // Gi-load nato ang student relationship para dili mag N/A
        $violation->load('student');

        // Gipasa nato ang data isip $violation
        return view('violations.show', compact('violation'));
    }

    public function edit(ViolationRecord $violation)
    {
        $students = Student::orderBy('last_name')->get();

        // Gipasa nato isip $violation
        return view('violations.edit', compact('violation', 'students'));
    }

    public function update(Request $request, ViolationRecord $violation)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date_reported' => 'required|date',
            'date_of_incident' => 'required|date',
            'reporting_personnel' => 'required|string|max:255',
            'office' => 'required|string|max:255',
            'violation_category' => 'required|in:Academic,College',
            'violation_type' => 'required|in:Minor,Major',
            'specific_violation' => 'required|string|max:500',
            'incident_details' => 'required|string',
            'evidence_attached' => 'boolean',
            'witness' => 'nullable|string|max:255',
            'hearing_schedule' => 'nullable|date',
            'decision' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
        ]);

        $validated['evidence_attached'] = $request->has('evidence_attached');

        // Gi-update nato ang $violation
        $violation->update($validated);

        return redirect()->route('violations.index')->with('success', 'Violation record updated successfully.');
    }

    public function destroy(ViolationRecord $violationRecord)
    {
        $violationRecord->delete();

        return redirect()->route('violations.index')->with('success', 'Violation record removed successfully.');
    }
}
