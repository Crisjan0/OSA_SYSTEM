<?php

namespace App\Http\Controllers;

use App\Models\SanctionMonitoring;
use App\Models\Student;
use Illuminate\Http\Request;

class SanctionMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $monitorings = SanctionMonitoring::query()
            ->with('student')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('violation', 'like', "%{$search}%")
                    ->orWhere('offense_number', 'like', "%{$search}%")
                    ->orWhere('sanction', 'like', "%{$search}%")
                    ->orWhere('completion_status', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($q) use ($search) {
                        $q->where('last_name', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('student_no', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(20)
            ->appends(['search' => $search]);

        return view('sanction-monitorings.index', compact('monitorings', 'search'));
    }

    public function complete(SanctionMonitoring $sanctionMonitoring)
    {
        $sanctionMonitoring->update([
            'completion_status' => 'Completed',
            'end_date' => now()->toDateString(),
        ]);

        $record = $sanctionMonitoring->violationRecord;
        if ($record) {
            $record->update(['status' => 'Sanction Completed']);
        }

        return back()->with('success', 'Sanction marked as completed.');
    }
}
