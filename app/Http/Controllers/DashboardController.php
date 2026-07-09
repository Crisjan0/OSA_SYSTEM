<?php

namespace App\Http\Controllers;

use App\Models\SanctionMonitoring;
use App\Models\Student;
use App\Models\ViolationRecord;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCases = ViolationRecord::count();
        $pendingCases = ViolationRecord::whereIn('status', ['New Case', 'Pending Investigation', 'Under Preliminary Review', 'Under Conference', 'Under Hearing', 'Pending Decision'])->count();
        $resolvedCases = ViolationRecord::whereIn('status', ['Resolved', 'Closed', 'Sanction Completed', 'Archived'])->count();
        $minorAcademicCases = ViolationRecord::where('violation_category', 'Academic')->where('violation_type', 'Minor')->count();
        $majorAcademicCases = ViolationRecord::where('violation_category', 'Academic')->where('violation_type', 'Major')->count();
        $minorCollegeCases = ViolationRecord::where('violation_category', 'College')->where('violation_type', 'Minor')->count();
        $majorCollegeCases = ViolationRecord::where('violation_category', 'College')->where('violation_type', 'Major')->count();

        $repeatOffenders = Student::whereHas('violationRecords', function ($query) {
            $query->havingRaw('COUNT(*) > 1');
        })->count();

        $suspendedStudents = SanctionMonitoring::where('completion_status', '!=', 'Completed')
            ->where('sanction', 'like', '%Suspension%')
            ->count();

        $probationStudents = SanctionMonitoring::where('completion_status', '!=', 'Completed')
            ->where('sanction', 'like', '%Probation%')
            ->count();

        return view('dashboard', compact(
            'totalCases', 'pendingCases', 'resolvedCases',
            'minorAcademicCases', 'majorAcademicCases', 'minorCollegeCases', 'majorCollegeCases',
            'repeatOffenders', 'suspendedStudents', 'probationStudents'
        ));
    }

    public function monthlyReport(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        $categories = [
            ['category' => 'Minor Academic', 'filter' => ['Academic', 'Minor']],
            ['category' => 'Major Academic', 'filter' => ['Academic', 'Major']],
            ['category' => 'Minor College', 'filter' => ['College', 'Minor']],
            ['category' => 'Major College', 'filter' => ['College', 'Major']],
        ];

        $report = [];
        foreach ($categories as $cat) {
            $row = ['category' => $cat['category'], 'first' => 0, 'second' => 0, 'third' => 0, 'fourth' => 0, 'fifthPlus' => 0];
            $records = ViolationRecord::where('violation_category', $cat['filter'][0])
                ->where('violation_type', $cat['filter'][1])
                ->whereYear('date_of_incident', $year)
                ->get();

            foreach ($records as $record) {
                switch ($record->current_offense_number) {
                    case '1st': $row['first']++; break;
                    case '2nd': $row['second']++; break;
                    case '3rd': $row['third']++; break;
                    case '4th': $row['fourth']++; break;
                    default: $row['fifthPlus']++; break;
                }
            }
            $row['total'] = $row['first'] + $row['second'] + $row['third'] + $row['fourth'] + $row['fifthPlus'];
            $report[] = $row;
        }

        return view('reports.monthly', compact('report', 'months', 'year'));
    }

    public function studentReport(Student $student)
    {
        $student->load(['violationRecords', 'sanctionMonitorings']);
        $violations = $student->violationRecords()->latest()->get();

        $totalMinorAcademic = $violations->where('violation_category', 'Academic')->where('violation_type', 'Minor')->count();
        $totalMajorAcademic = $violations->where('violation_category', 'Academic')->where('violation_type', 'Major')->count();
        $totalMinorCollege = $violations->where('violation_category', 'College')->where('violation_type', 'Minor')->count();
        $totalMajorCollege = $violations->where('violation_category', 'College')->where('violation_type', 'Major')->count();

        $totalViolations = $violations->count();
        $currentStanding = $totalViolations == 0 ? 'Good Standing' : ($totalMajorAcademic >= 3 || $totalMajorCollege >= 3 ? 'Suspended' : 'Probation');

        $activeSanctions = SanctionMonitoring::where('student_id', $student->id)
            ->where('completion_status', '!=', 'Completed')
            ->count();

        return view('reports.student', compact(
            'student', 'violations', 'totalMinorAcademic', 'totalMajorAcademic',
            'totalMinorCollege', 'totalMajorCollege', 'totalViolations',
            'currentStanding', 'activeSanctions'
        ));
    }
}
