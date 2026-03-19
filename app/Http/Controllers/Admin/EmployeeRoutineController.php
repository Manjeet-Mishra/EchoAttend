<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SiteVisit; // ✅ Correct Model
use Illuminate\Support\Facades\Auth;

class EmployeeRoutineController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        // ✅ Sirf same company ke employees dikhayega
        $employees = User::where('company_code', $admin->company_code)
            ->where('role', 'employee')
            ->orderBy('name')
            ->get();

        return view('admin.employee_routine', compact('employees'));
    }

    // 👇 NEW METHOD
    public function show($id)
{
    $admin = Auth::user();

    $employee = User::where('id', $id)
        ->where('company_code', $admin->company_code)
        ->where('role', 'employee')
        ->firstOrFail();

    $routines  = SiteVisit::where('user_id', $employee->id)
        ->orderBy('created_at', 'desc')
        ->get();

    // If request from fetch (ajax), return only inner partial (no layout)
    if (request()->ajax()) {
        return view('admin.partials._employee_routine_inner', compact('employee', 'routines'))->render();
    }

    // fallback (full page) if needed
    return view('admin.partials.employee_routine_details', compact('employee', 'routines'));
}

}
