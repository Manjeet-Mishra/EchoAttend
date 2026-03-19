<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\User;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveController extends Controller
{
    /**
     * Employee Leave Apply Page
     */
    public function create()
    {
        $user = Auth::user();
        return view('admin.employee.leave_employee', compact('user'));
    }

    /**
     * Store Leave Application
     */
    public function store(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date|after_or_equal:today',
            'to_date'   => 'required|date|after_or_equal:from_date',
            'reason'    => 'required|string|max:1000',
            'location'  => 'required|string|max:255',
        ]);

        $user = Auth::user();

        $fromDate  = Carbon::parse($request->from_date);
        $toDate    = Carbon::parse($request->to_date);
        $totalDays = $fromDate->diffInDays($toDate) + 1;

        Leave::create([
            'user_id'      => $user->id,
            'company_id'   => $user->company_id ?? null,
            'company_code' => $user->company_code ?? null,
            'from_date'    => $fromDate,
            'to_date'      => $toDate,
            'total_days'   => $totalDays,
            'reason'       => $request->reason,
            'status'       => 'pending',
            'approved_by'  => null,
        ]);

        return redirect()
            ->route('employee.leave.form')
            ->with('success', 'Leave application submitted successfully!');
    }

    /**
     * Admin View: All Leaves
     */
    public function index()
    {
        $leaves = Leave::with(['user:id,name', 'approver:id,name'])
            ->latest()
            ->paginate(15);

        return view('admin.leaves.index', compact('leaves'));
    }

    /**
     * Admin: Approve / Reject Leave
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $leave = Leave::findOrFail($id);
        $leave->update([
            'status' => $request->status,
            'approved_by' => Auth::id(),
        ]);

        return back()->with('success', "Leave has been {$request->status}!");
    }

    /* ======================================================
     |  ADMIN: MANAGE YEARLY LEAVE (PER EMPLOYEE)
     ====================================================== */

    /**
     * Load per-employee leave management screen
     */
    public function manageYearlyLeave()
    {
        $admin = Auth::user();

        // find admin's organisation
        $organisation = Organisation::where('company_code', $admin->company_code)->first();

        if (!$organisation) {
            abort(404, 'Organisation not found.');
        }

        // fetch all employees under the same organisation
        $employees = User::where('company_code', $admin->company_code)
    ->whereIn('role', ['employee', 'manager'])
    ->orderBy('name')
    ->get();


        return view('admin.leavemanage', compact('organisation', 'employees'));
    }

    /**
     * Update annual leave for multiple employees
     */
    public function updateMultipleLeave(Request $request)
    {
        $request->validate([
            'leaves' => 'required|array',
            'leaves.*.annual' => 'required|integer|min:0|max:365',
        ]);

        $admin = Auth::user();

        foreach ($request->leaves as $employeeId => $data) {

            $employee = User::where('id', $employeeId)
                ->where('company_code', $admin->company_code)
                ->first();

            if (!$employee) {
                continue; // skip if employee doesn't belong to admin
            }

            // update annual quota
            $employee->annual_leave = $data['annual'];

            // optional: auto-update remaining leave
            if (property_exists($employee, 'used_leave')) {
                $employee->remaining_leave = max(0, $data['annual'] - $employee->used_leave);
            }

            $employee->save();
        }

        return back()->with('success', 'Annual leave quotas updated successfully!');
    }
}
