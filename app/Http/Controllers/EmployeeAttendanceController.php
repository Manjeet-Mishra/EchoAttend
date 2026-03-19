<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EmployeeAttendanceController extends Controller
{
    public function history(Request $request)
{
    $user = Auth::user();

    $filter     = $request->get('filter', 'last10');
    $start_date = $request->get('start_date');
    $end_date   = $request->get('end_date');
    $search     = trim($request->get('q', ''));

    // Base query with eager loading
    $query = Attendance::with('user:id,name,email,company_code');

    // Role-based filtering
    if ($user->role === 'admin') {
        // Admin → all employees in the company
        $query->whereHas('user', fn($uq) =>
            $uq->where('company_code', $user->company_code)
        );
    } elseif ($user->role === 'manager' || $user->role === 'employee') {
        // Employee & Manager → only own attendance
        $query->where('user_id', $user->id);
    }

    // Date filter
    $now = Carbon::now();
    $rangeStart = null;
    $rangeEnd   = null;

    switch($filter){
        case 'today':
            $rangeStart = $rangeEnd = $now->toDateString();
            break;
        case 'yesterday':
            $rangeStart = $rangeEnd = $now->copy()->subDay()->toDateString();
            break;
        case 'last10':
            $rangeStart = $now->copy()->subDays(10)->toDateString();
            $rangeEnd   = $now->toDateString();
            break;
        case 'last_month':
            $rangeStart = $now->copy()->subMonth()->startOfMonth()->toDateString();
            $rangeEnd   = $now->copy()->subMonth()->endOfMonth()->toDateString();
            break;
        case 'last2':
            $rangeStart = $now->copy()->subMonths(2)->toDateString();
            $rangeEnd   = $now->toDateString();
            break;
        case 'last3':
            $rangeStart = $now->copy()->subMonths(3)->toDateString();
            $rangeEnd   = $now->toDateString();
            break;
        case 'other':
            if($start_date && $end_date){
                $rangeStart = Carbon::parse($start_date)->toDateString();
                $rangeEnd   = Carbon::parse($end_date)->toDateString();
            }
            break;
        default:
            $rangeStart = $now->copy()->subDays(10)->toDateString();
            $rangeEnd   = $now->toDateString();
    }

    if($rangeStart && $rangeEnd){
        $query->whereBetween('date', [$rangeStart, $rangeEnd]);
    }

    // Search filter — only for admin
    if ($user->role === 'admin' && $search !== '') {
        $query->whereHas('user', fn($uq) =>
            $uq->where(fn($sub) =>
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
            )
        );
    }

    // Fetch sorted & paginated
    $attendances = $query->orderByDesc('date')->paginate(15)->withQueryString();

    // AJAX → only table
    if ($request->ajax()) {
        return view('admin.employee.partials.attendance_table', compact('attendances'))->render();
    }

    // Normal page load
    return view('admin.employee.attendance_view', compact('attendances', 'filter', 'start_date', 'end_date', 'user'));
}

}
