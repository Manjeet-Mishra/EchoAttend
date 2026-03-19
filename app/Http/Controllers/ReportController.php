<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;
use App\Exports\CheckInOutExport;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports');
    }

    public function downloadAttendance(Request $request)
    {
        $duration = $request->input('duration');
        if (!$duration) return back()->with('error', '⚠️ Please select a duration first.');
        return Excel::download(new AttendanceExport($duration), 'attendance_report.xlsx');
    }

    public function viewAttendance(Request $request)
    {
        $duration = $request->input('duration');
        if (!$duration) return back()->with('error', '⚠️ Please select a duration first.');

        $companyCode = auth()->user()->company_code;

        $query = Attendance::with('user')
            ->whereHas('user', function ($q) use ($companyCode) {
                $q->where('company_code', $companyCode);
            });

        $today = now();

        switch ($duration) {
            case 'same_month':
                $query->whereMonth('date', $today->month)->whereYear('date', $today->year);
                break;
            case 'previous_month':
                $prev = $today->copy()->subMonth();
                $query->whereMonth('date', $prev->month)->whereYear('date', $prev->year);
                break;
            case 'last_2_months':
                $query->where('date', '>=', $today->copy()->subMonths(2)->startOfMonth());
                break;
            case 'last_3_months':
                $query->where('date', '>=', $today->copy()->subMonths(3)->startOfMonth());
                break;
            case 'all':
                break;
        }

        $attendances = $query->orderBy('date', 'desc')->get();
        return view('admin.reports.attendance-view', ['data' => $attendances]);
    }

    public function downloadCheckInOut(Request $request)
    {
        $duration = $request->input('duration');
        $officeTime = $request->input('office_time') ?? '09:00:00';
        if (!$duration) return back()->with('error', '⚠️ Please select a duration first.');
        return Excel::download(new CheckInOutExport($duration, $officeTime), 'checkinout_report.xlsx');
    }

    public function viewCheckInOut(Request $request)
    {
        $duration = $request->input('duration');
        if (!$duration) return back()->with('error', '⚠️ Please select a duration first.');

        $officeTime = $request->input('office_time') ?? '09:00:00';
        $query = (new CheckInOutExport($duration, $officeTime))->collection();
        return view('admin.reports.checkinout-view', ['data' => $query, 'officeTime' => $officeTime]);
    }
}
