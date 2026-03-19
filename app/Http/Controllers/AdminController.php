<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\Notification;
use App\Models\Leave;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    // ✅ Dashboard
    public function dashboard()
    {
        $admin = auth()->user();
        $todayDate = Carbon::today()->toDateString();

        // 🟢 Pending employees (awaiting approval)
        $pending = User::where('role', 'employee')
            ->where('status', 'pending')
            ->where('company_code', $admin->company_code)
            ->get();

        // 🟢 Approved employees + managers + admins
        if ($admin->role === 'manager') {
    // Manager: show own record + assigned employees
    $employees = $admin->managedEmployees()
        ->where('status', 'approved')
        ->get()
        ->prepend($admin); // include self
} else {
    // Admin: show all
    $employees = User::whereIn('role', ['employee', 'manager', 'admin', 'accountant'])
        ->where('status', 'approved')
        ->where('company_code', $admin->company_code)
        ->get(['id', 'name', 'email', 'company_code', 'role']);
}



        // 🟢 Include admins even if not head
        $admins = User::where('role', 'admin')
            ->where('status', 'approved')
            ->where('company_code', $admin->company_code)
            ->get();

        // 🟢 Today’s attendance
        $today = Attendance::with('user')
            ->whereHas('user', function ($q) use ($admin) {
                $q->where('company_code', $admin->company_code);
            })
            ->whereDate('date', $todayDate)
            ->latest()
            ->get();

        // 🟢 Pending leave requests
        $pendingLeaves = Leave::with('user')
            ->where('status', 'pending')
            ->whereHas('user', fn($q) => $q->where('company_code', $admin->company_code))
            ->get();

        // 🟢 Today’s leave records
        $todaysLeaves = Leave::with('user')
    ->where('status', 'approved')    // <-- 🟢 Add this line
    ->whereHas('user', fn($q) => $q->where('company_code', $admin->company_code))
    ->whereDate('from_date', '<=', $todayDate)
    ->whereDate('to_date', '>=', $todayDate)
    ->get();


        // 🟢 Employees/admins/managers who have not marked attendance today
        $attendedIds = $today->pluck('user_id')->unique();
        $remainingAttendance = $employees->whereNotIn('id', $attendedIds)->values();

        // 🧮 Counts
        $totalEmployees = $employees->count();
        $absentToday = $remainingAttendance->count();

        // 🕒 Current admin’s own attendance record
        $attendance = Attendance::firstOrNew([
            'user_id' => $admin->id,
            'date' => $todayDate,
        ]);
        

        // ✅ Send all data to view
        return view('admin.dashboard', compact(
            'pending',
            'today',
            'attendance',
            'employees',
            'admins',
            'totalEmployees',
            'pendingLeaves',
            'remainingAttendance',
            'todaysLeaves',
            'absentToday',
        ));
    }

    // ✅ Employee Listing
    public function employees(Request $request)
    {
        $admin = auth()->user();

        $query = User::whereIn('role', ['employee', 'manager', 'admin', 'accountant'])
            ->where('status', 'approved')
            ->where('company_code', $admin->company_code);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $employees = $query->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.employee.partials.table', compact('employees'))->render(),
                'pagination' => view('admin.employee.partials.pagination', compact('employees'))->render(),
            ]);
        }

        return view('admin.employee.index', compact('employees'));
    }

    // ✅ Notifications
    public function notifications()
    {
        $admin = auth()->user();
        $notifications = Notification::where('user_id', $admin->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->update(['read' => true]);

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllNotificationsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('read', false)
            ->update(['read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    // ✅ Profile
    public function profile()
    {
        $admin = auth()->user();
        return view('admin.profile', compact('admin'));
    }

    // ✅ Freeze Employee
    public function freezeEmployee($id)
    {
        $admin = auth()->user();

        $employee = User::where('company_code', $admin->company_code)
            ->where('id', $id)
            ->firstOrFail();

        $employee->status = 'frozen';
        $employee->save();

        return response()->json([
            'success' => true,
            'message' => "{$employee->name} has been frozen successfully."
        ]);
    }

    // ✅ Frozen Employees List
    public function frozenList()
    {
        $admin = auth()->user();
        $frozenEmployees = User::where('company_code', $admin->company_code)
            ->where('status', 'frozen')
            ->get();

        return view('admin.employee.partials.freeze', compact('frozenEmployees'));
    }

    // ✅ Unfreeze Employee
    public function unfreezeEmployee($id)
    {
        $admin = auth()->user();
        $employee = User::where('company_code', $admin->company_code)
            ->where('id', $id)
            ->where('status', 'frozen')
            ->firstOrFail();

        $employee->status = 'approved';
        $employee->save();

        return back()->with('success', "{$employee->name} has been unfrozen successfully.");
    }

    // ✅ Update Role (Head Admin Only)
    public function updateRole(Request $request, $id)
    {
        $headAdmin = auth()->user();

        if ($headAdmin->admin_level !== 'head') {
            return back()->with('error', 'Only Head Admin can update roles.');
        }

        $user = User::where('id', $id)
            ->where('company_code', $headAdmin->company_code)
            ->firstOrFail();

        $validated = $request->validate([
            'role' => 'required|in:employee,manager,admin,accountant',
            'admin_level' => 'nullable|in:level1',
        ]);

        $user->role = $validated['role'];

        if ($validated['role'] === 'admin') {
            $user->admin_level = $validated['admin_level'] ?? 'none';
        } else {
            $user->admin_level = 'none';
        }

        $user->save();

        return back()->with('success', "{$user->name}'s role updated successfully.");
    }

    // ✅ Update Attendance
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:present,absent',
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->status = $request->status;
        $attendance->save();

        return back()->with('success', 'Attendance updated successfully.');
    }

    // ✅ Approve Employee
    public function approveEmployee(Request $request, $id)
    {
        $admin = auth()->user();

        $employee = User::where('company_code', $admin->company_code)
            ->where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        $validated = $request->validate([
            'role' => 'required|in:employee,manager,admin,accountant',
            'admin_level' => 'nullable|in:level1',
        ]);

        $employee->role = $validated['role'];
        $employee->admin_level = $validated['admin_level'] ?? 'none';
        $employee->status = 'approved';
        $employee->save();

        Notification::create([
            'user_id' => $employee->id,
            'title' => 'Account Approved',
            'message' => 'Your account has been approved by admin.',
        ]);

        return back()->with('success', "{$employee->name} has been approved successfully!");
    }

    // ❌ Reject Pending Employee
    public function reject($id)
    {
        $admin = auth()->user();

        $employee = User::where('company_code', $admin->company_code)
            ->where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        $employee->status = 'rejected';
        $employee->save();

        Notification::create([
            'user_id' => $employee->id,
            'title' => 'Account Rejected',
            'message' => 'Your account registration request has been rejected by admin.',
        ]);

        return back()->with('error', "{$employee->name}'s request has been rejected successfully.");
    }

    // ✅ Employee Routine
    public function employeeRoutine()
    {
        $admin = auth()->user();

        $employees = User::where('company_code', $admin->company_code)
            ->where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('admin.employee_routine', compact('employees'));
    }

    public function employeeRoutineDetails($id)
    {
        $employee = User::findOrFail($id);

        if ($employee->company_code !== auth()->user()->company_code) {
            abort(403, 'Unauthorized');
        }

        $visits = $employee->siteVisits()->orderBy('visit_date', 'desc')->get();

        return view('admin.partials.employee_routine_details', compact('employee', 'visits'));
    }

    // ✅ Settings & Appearance
    public function settings()
    {
        return view('admin.settings');
    }

    public function appearance()
    {
        return view('admin.settings.appearance');
    }
    
    public function managers()
{
    $admin = auth()->user();

    $managers = User::where('role', 'manager')
        ->where('company_code', $admin->company_code)
        ->get();

    return view('admin.manager.index', compact('managers'));
}

public function editManager($id)
{
    $manager = User::findOrFail($id);
    $employees = User::where('role', 'employee')
        ->where('company_code', $manager->company_code)
        ->get();

    return view('admin.manager.edit', compact('manager', 'employees'));
}

public function updateAssignments(Request $request, $id)
{
    $manager = User::findOrFail($id);

    $employeeIds = $request->input('employees', []);

    // Sync employees for manager
    $manager->managedEmployees()->sync($employeeIds);

    return back()->with('success', 'Assignments updated successfully.');
}

// ===============================
// 🟢 Approve Leave Request
// ===============================
public function approveLeave($id)
{
    $admin = auth()->user();

    // Find leave of same company
    $leave = Leave::where('id', $id)
        ->whereHas('user', fn($q) => $q->where('company_code', $admin->company_code))
        ->firstOrFail();

    // Update leave status
    $leave->status = 'approved';
    $leave->approved_by = $admin->id;
    $leave->save();

    // Update user's remaining leave
    $user = $leave->user;
    $days = Carbon::parse($leave->from_date)->diffInDays(Carbon::parse($leave->to_date)) + 1;

    $user->remaining_leave = max(0, $user->remaining_leave - $days);
    $user->save();

    // Optional notification
    Notification::create([
        'user_id' => $user->id,
        'title' => 'Leave Approved',
        'message' => 'Your leave request has been approved.',
    ]);

    return back()->with('success', 'Leave approved successfully.');
}

public function rejectLeave($id)
{
    $leave = Leave::findOrFail($id);

    $leave->status = 'rejected';
    $leave->save();

    return back()->with('error', 'Leave rejected.');
}
}
