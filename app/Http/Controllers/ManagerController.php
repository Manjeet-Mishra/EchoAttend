<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Leave;
use App\Models\SiteVisit;
use App\Models\ConveyanceRequest;

class ManagerController extends Controller
{
    /**
     * 📊 Manager Dashboard: Self Attendance + Team Overview
     */
    public function dashboard()
    {
        $manager = Auth::user();
        $today = Carbon::today()->toDateString();

        // Manager's Own Attendance
        $attendance = Attendance::where('user_id', $manager->id)
            ->whereDate('date', $today)
            ->first();

        // Team Employees Under This Manager
        $team = $manager->managedEmployees()
            ->where('status', 'approved')
            ->get();

        $teamIds = $team->pluck('id');
        $teamCount = $team->count();

        // Today's Attendance for Team
        $todayAttendance = Attendance::with('user')
            ->whereIn('user_id', $teamIds)
            ->whereDate('date', $today)
            ->get();

        $presentCount = $todayAttendance->count();

        // Absent Team Members
        $presentIds = $todayAttendance->pluck('user_id')->unique();
        $absentList = $team->whereNotIn('id', $presentIds)->values();
        $absentCount = $absentList->count();

        // Team Leave Records For Today
        $teamLeaves = Leave::with('user')
            ->whereIn('user_id', $teamIds)
            ->whereDate('from_date', '<=', $today)
            ->whereDate('to_date', '>=', $today)
            ->get();

        // Summary Metrics
        $totalMembers = $teamCount;
        $presentToday = $presentCount;
        $leaveToday = $teamLeaves->count();
        $absentToday = $totalMembers - ($presentToday + $leaveToday);

        return view('admin.manager.dashboard', compact(
            'manager',
            'attendance',
            'team',
            'teamCount',
            'todayAttendance',
            'presentCount',
            'absentList',
            'absentCount',
            'teamLeaves',
            'totalMembers',
            'presentToday',
            'absentToday',
            'leaveToday'
        ));
    }

    /**
     * 👤 Individual Employee Attendance Detail
     */
    public function employeeAttendance($id)
    {
        $manager = auth()->user();

        $employee = $manager->managedEmployees()
            ->where('users.id', $id)
            ->first();

        if (!$employee) {
            abort(403, 'Access denied: This employee is not assigned to you.');
        }

        $attendance = $employee->attendances()->latest()->first();

        return view('manager.employee-attendance', compact('employee', 'attendance'));
    }

    public function attendance()
    {
        $user = auth()->user();

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', now()->toDateString())
            ->first();

        return view('manager.attendance', compact('attendance'));
    }

    public function attendanceAction(Request $request)
    {
        return app(\App\Http\Controllers\AttendanceController::class)
            ->attendanceAction($request);
    }

    public function teamAttendance(Request $request)
    {
        $manager = Auth::user();

        $team = $manager->managedEmployees()
            ->where('status', 'approved')
            ->get();

        $employeeId = $request->employee_id;

        if (!$employeeId) {
            return view('manager.attendance.index', [
                'team' => $team,
                'attendance' => collect(),
                'employeeId' => null
            ]);
        }

        $employee = $team->where('id', $employeeId)->first();
        if (!$employee) abort(403, 'Access denied.');

        $query = Attendance::where('user_id', $employeeId);

        $filter = $request->filter;
        $from   = $request->from;
        $to     = $request->to;

        if ($filter === 'today') {
            $query->whereDate('date', today());
        } elseif ($filter === 'yesterday') {
            $query->whereDate('date', today()->subDay());
        } elseif ($filter === 'this_month') {
            $query->whereMonth('date', now()->month)
                ->whereYear('date', now()->year);
        } elseif ($filter === 'last_month') {
            $query->whereMonth('date', now()->subMonth()->month)
                ->whereYear('date', now()->subMonth()->year);
        } elseif ($from && $to) {
            $query->whereBetween('date', [$from, $to]);
        }

        $attendance = $query->orderBy('date', 'desc')->get();

        return view('manager.attendance.index', compact('team', 'attendance', 'employeeId'));
    }

    public function teamAttendanceHistory(Request $request)
{
    $manager = Auth::user();

    // Same company ke employees
    $teamIds = User::where('company_id', $manager->company_id)
                    ->where('role', 'employee')
                    ->pluck('id')
                    ->toArray();

    // 🔥 Manager ka khud ka ID bhi add karo
    $teamIds[] = $manager->id;

    $query = Attendance::with('user')
                        ->whereIn('user_id', $teamIds);

    // Month filter (optional)
    if ($request->filled('month')) {
        $start = \Carbon\Carbon::parse($request->month)->startOfMonth();
        $end   = \Carbon\Carbon::parse($request->month)->endOfMonth();
        $query->whereBetween('date', [$start, $end]);
    }

    $attendances = $query->latest('date')->paginate(15);

    return view('admin.employee.history', compact('attendances'));
}

    public function team()
    {
        $manager = auth()->user();

        $team = $manager->managedEmployees()->get();
        $today = now()->toDateString();

        $attendanceData = Attendance::whereDate('date', $today)
            ->whereIn('user_id', $team->pluck('id'))
            ->get()
            ->keyBy('user_id');

        $teamLeaves = Leave::whereIn('user_id', $team->pluck('id'))
            ->whereDate('from_date', '<=', $today)
            ->whereDate('to_date', '>=', $today)
            ->get();

        $totalMembers = $team->count();
        $presentToday = $attendanceData->where('status', 'present')->count();
        $leaveToday = $teamLeaves->count();
        $absentToday = $totalMembers - ($presentToday + $leaveToday);

        return view('manager.team', compact(
            'team',
            'attendanceData',
            'totalMembers',
            'presentToday',
            'absentToday',
            'leaveToday'
        ));
    }

    public function index()
    {
        $managerId = Auth::id();
        $employees = Employee::where('manager_id', $managerId)->get();

        return view('manager.routine', compact('employees'));
    }

    public function show($id, Request $request)
    {
        $employee = User::findOrFail($id);

        $query = SiteVisit::where('user_id', $id)
            ->orderBy('visit_date', 'desc');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('site_name', 'like', "%{$search}%")
                    ->orWhere('complain_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filter')) {
            $filter = $request->filter;

            if ($filter == 'today') {
                $query->whereDate('visit_date', today());
            } elseif ($filter == 'yesterday') {
                $query->whereDate('visit_date', today()->subDay());
            } elseif ($filter == 'this_month') {
                $query->whereMonth('visit_date', now()->month)
                    ->whereYear('visit_date', now()->year);
            } elseif ($filter == 'last_month') {
                $query->whereMonth('visit_date', now()->subMonth()->month)
                    ->whereYear('visit_date', now()->subMonth()->year);
            }
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('visit_date', [$request->from, $request->to]);
        }

        $visits = $query->paginate(20);

        $visits->getCollection()->transform(function ($visit) {

            $visit->in_image_url = $visit->in_image
                ? asset('storage/' . $visit->in_image)
                : null;

            $visit->out_image_url = $visit->out_image
                ? asset('storage/' . $visit->out_image)
                : null;

            $visit->doc_image_url = $visit->doc_img
                ? asset('storage/' . $visit->doc_img)
                : null;

            return $visit;
        });

        return view('manager.employee_routine', compact('employee', 'visits'));
    }

    public function siteData()
    {
        $manager = auth()->user();

        $employees = $manager->managedEmployees()->get();

        return view('manager.site-data', compact('employees'));
    }

    public function employeeRoutine($employeeId)
    {
        $visits = SiteVisit::where('user_id', $employeeId)
            ->with('user')
            ->orderBy('visit_date', 'desc')
            ->get();

        return view('manager.partials.employee_routine', compact('visits'));
    }


    /* ----------------------------------------------------------
     * 🚀 NEW: TEAM LEAVE MANAGEMENT SECTION (Manager)
     * ---------------------------------------------------------- */

public function teamLeaves()
{
    // Manager ke team ke employees ke IDs fetch karna
    $teamIds = \DB::table('manager_employee')
        ->where('manager_id', auth()->id())
        ->pluck('employee_id');

    // Pending leaves
    $pendingLeaves = \App\Models\Leave::with('user')
        ->whereIn('user_id', $teamIds)
        ->where('status', 'pending')
        ->orderBy('id', 'desc')
        ->get();

    // Approved leaves count
    $approvedCount = \App\Models\Leave::whereIn('user_id', $teamIds)
        ->where('status', 'approved')
        ->count();

    // Rejected leaves count
    $rejectedCount = \App\Models\Leave::whereIn('user_id', $teamIds)
        ->where('status', 'rejected')
        ->count();

    return view('manager.leave.index', compact('pendingLeaves', 'approvedCount', 'rejectedCount'));
}


    public function approveLeave($id)
    {
        $manager = Auth::user();

        $leave = Leave::findOrFail($id);

        if (!$manager->managedEmployees()->where('users.id', $leave->user_id)->exists()) {
            abort(403, 'Access denied');
        }

        $leave->status = 'approved';
        $leave->approved_by = $manager->id;
        $leave->save();

        return back()->with('success', 'Leave approved successfully.');
    }

    public function rejectLeave($id)
    {
        $manager = Auth::user();

        $leave = Leave::findOrFail($id);

        if (!$manager->managedEmployees()->where('users.id', $leave->user_id)->exists()) {
            abort(403, 'Access denied');
        }

        $leave->status = 'rejected';
        $leave->approved_by = $manager->id;
        $leave->save();

        return back()->with('success', 'Leave rejected successfully.');
    }
    
/* ----------------------------------------------------------
 * 🚗 CONVEYANCE APPROVAL SECTION (Manager)
 * ---------------------------------------------------------- */

public function approveConveyance($id)
{
    $manager = auth()->user();

    $conveyance = ConveyanceRequest::findOrFail($id);

    // 🚫 Manager cannot approve his own request
    if ($conveyance->user_id == $manager->id) {
        return back()->with('error','You cannot approve your own request.');
    }

    // 🔐 Security Check
    if (
        !$manager->managedEmployees()
            ->where('users.id', $conveyance->user_id)
            ->exists()
        || $conveyance->status !== 'submitted'
    ) {
        abort(403, 'Access denied');
    }

    $conveyance->update([
        'status'     => 'manager_approved',
        'manager_id' => $manager->id,
    ]);

    return back()->with('success', 'Conveyance approved successfully.');
}


public function rejectConveyance(Request $request, $id)
{
    $request->validate([
        'reject_reason' => 'required|string|max:1000',
    ]);

    $manager = auth()->user();
    $conveyance = ConveyanceRequest::findOrFail($id);

    if (
        !$manager->managedEmployees()
            ->where('users.id', $conveyance->user_id)
            ->exists()
        || $conveyance->status !== 'submitted'
    ) {
        abort(403, 'Access denied');
    }

    $conveyance->update([
        'status' => 'manager_rejected',
        'manager_id' => $manager->id,
        'manager_reject_reason' => $request->reject_reason,
    ]);

    return back()->with('success', 'Conveyance rejected successfully with reason.');
}

public function conveyanceIndex()
{
    $manager = auth()->user();

    $teamIds = $manager->managedEmployees()->pluck('id');

    $requests = ConveyanceRequest::with(['user','items'])
        ->whereIn('user_id', $teamIds)
        ->where('status', 'submitted')
        ->latest()
        ->get();

    return view('admin.manager.conveyance.index', compact('requests'));
}

}
