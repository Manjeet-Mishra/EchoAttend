<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $employees = collect();

        if ($user->role === 'admin') {
            $employees = User::where('role', 'employee')
                ->where('company_code', $user->company_code)
                ->where('status', 'approved')
                ->get(['id', 'name']);
        }

        $attendance = null;
        return view('admin.dashboard', compact('employees', 'attendance'));
    }

    /**
     * ✅ MAIN ATTENDANCE PAGE (WITH MONTHLY SUMMARY)
     */
    public function show(Request $request)
    {
        $authUser = Auth::user();
        $employees = collect();

        // Default user = logged in
        $user = $authUser;

        // Admin viewing employee
        if ($authUser->role === 'admin' && $request->filled('employee_id')) {
            $user = User::where('id', $request->employee_id)
                ->where('company_code', $authUser->company_code)
                ->firstOrFail();
        }

        // Today attendance
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->latest('checkin_time')
            ->first();

        // Employee list for admin
        if ($authUser->role === 'admin') {
            $employees = User::where('role', 'employee')
                ->where('company_code', $authUser->company_code)
                ->where('status', 'approved')
                ->get(['id', 'name']);
        }

        // 🔥 MONTHLY SUMMARY
        $summary = $this->monthlySummary($user->id, $request->month);

        return view(
            'admin.employee.attendance',
            compact('attendance', 'employees', 'summary')
        );
    }

    /**
     * ✅ MONTHLY ATTENDANCE SUMMARY (CORE LOGIC)
     */
    public function monthlySummary($userId, $month = null)
{
    $month = $month ?? now()->format('Y-m');

    $start = Carbon::parse($month)->startOfMonth();
    $end   = Carbon::parse($month)->endOfMonth();

    $totalDays = $start->daysInMonth;

    // Sundays
    $sundays = CarbonPeriod::create($start, $end)
        ->filter(fn ($date) => $date->isSunday())
        ->count();

    // Holidays
    $holidays = DB::table('holidays')
        ->whereBetween('date', [$start, $end])
        ->count();

    $workingDays = $totalDays - ($sundays + $holidays);

    // Present
    $present = Attendance::where('user_id', $userId)
        ->whereBetween('date', [$start, $end])
        ->where('status', 'present')
        ->count();

    // Leave
    $leave = Attendance::where('user_id', $userId)
        ->whereBetween('date', [$start, $end])
        ->where('status', 'leave')
        ->count();

    // 🔥 Correct Absent Calculation
    $absent = max($workingDays - ($present + $leave), 0);

    return [
        'month'        => $month,
        'totalDays'    => $totalDays,
        'workingDays'  => max($workingDays, 0),
        'present'      => $present,
        'absent'       => $absent,
        'leave'        => $leave,
    ];
}

    private function savePhoto(Request $request, $prefix = 'attendance')
    {
        if (!$request->photo_data) return null;

        $folder = public_path('storage/attendance_photos');
        if (!is_dir($folder)) mkdir($folder, 0755, true);

        $image = preg_replace('/^data:image\/\w+;base64,/', '', $request->photo_data);
        $image = str_replace(' ', '+', $image);
        $filename = "{$prefix}_" . Str::uuid() . ".png";
        file_put_contents($folder . '/' . $filename, base64_decode($image));

        return 'attendance_photos/' . $filename;
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo_data' => 'nullable|string',
            'employee_id' => 'nullable|exists:users,id',
        ]);

        $user = Auth::user();
        if ($user->role === 'admin' && $request->filled('employee_id')) {
            $user = User::where('id', $request->employee_id)
                ->where('company_code', Auth::user()->company_code)
                ->firstOrFail();
        }

        $today = Carbon::today();

        $attendance = Attendance::firstOrNew([
            'user_id' => $user->id,
            'date' => $today,
        ]);

        if ($attendance->checkin_time) {
            return response()->json(['error' => '❌ Already checked in today.']);
        }

        $attendance->status = 'present';
        $attendance->checkin_time = now();
        $attendance->checkin_lat = $request->latitude;
        $attendance->checkin_lng = $request->longitude;
        $attendance->is_auto_checkout = false;

        if ($request->photo_data) {
            $attendance->checkin_photo = $this->savePhoto($request, 'checkin');
        }

        $attendance->save();

        return response()->json(['success' => '✅ Checked-In successfully!', 'action' => 'checkin']);
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo_data' => 'nullable|string',
            'employee_id' => 'nullable|exists:users,id',
        ]);

        $user = Auth::user();
        if ($user->role === 'admin' && $request->filled('employee_id')) {
            $user = User::where('id', $request->employee_id)
                ->where('company_code', Auth::user()->company_code)
                ->firstOrFail();
        }

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->where('status', 'present')
            ->whereNull('checkout_time')
            ->first();

        if (!$attendance) {
            return response()->json(['error' => '❌ No active check-in found.']);
        }

        $attendance->checkout_time = now();
        $attendance->checkout_lat = $request->latitude;
        $attendance->checkout_lng = $request->longitude;
        $attendance->is_auto_checkout = false;

        if ($request->photo_data) {
            $attendance->checkout_photo = $this->savePhoto($request, 'checkout');
        }

        $attendance->save();

        return response()->json(['success' => '✅ Checked-Out successfully!', 'action' => 'checkout']);
    }

    public function attendanceAction(Request $request)
    {
        $attendance = Attendance::where('user_id', Auth::id())
            ->whereDate('date', today())
            ->first();

        $res = ($attendance && $attendance->checkin_time && !$attendance->checkout_time)
            ? $this->checkOut($request)
            : $this->checkIn($request);

        return $request->wantsJson() ? $res : back();
    }

    public function markAbsent()
    {
        if (Attendance::where('user_id', Auth::id())->whereDate('date', today())->exists()) {
            return back()->with('error', '❌ Attendance already marked today.');
        }

        Attendance::create([
            'user_id' => Auth::id(),
            'date' => today(),
            'status' => 'absent',
        ]);

        return back()->with('success', '✅ Marked as Absent.');
    }
public function history(Request $request)
{
    $filter = $request->get('filter', 'last10');
$start_date = $request->get('start_date');
$end_date = $request->get('end_date');
    $user = Auth::user();
    $query = Attendance::with('user');

    // ===== Role filtering =====
    if ($user->role === 'employee') {
        $query->where('user_id', $user->id);
    }

    elseif ($user->role === 'manager') {
        $teamIds = User::where('manager_id', $user->id)->pluck('id')->toArray();
        $teamIds[] = $user->id;
        $query->whereIn('user_id', $teamIds);
    }

    elseif ($user->role === 'admin') {
        $companyIds = User::where('company_code', $user->company_code)->pluck('id');
        $query->whereIn('user_id', $companyIds);
    }

    // ===== Date Filters =====
    $filter = $request->get('filter', 'last10');

    switch ($filter) {
        case 'today':
            $query->whereDate('date', today());
            break;

        case 'yesterday':
            $query->whereDate('date', today()->subDay());
            break;

        case 'last10':
            $query->whereBetween('date', [now()->subDays(10), now()]);
            break;

        case 'last_month':
            $query->whereBetween('date', [
                now()->subMonth()->startOfMonth(),
                now()->subMonth()->endOfMonth()
            ]);
            break;

        case 'other':
            if ($request->start_date && $request->end_date) {
                $query->whereBetween('date', [
                    $request->start_date,
                    $request->end_date
                ]);
            }
            break;
    }

    // ===== Search (admin only) =====
    if ($user->role === 'admin' && $request->filled('q')) {
        $search = $request->q;

        $query->whereHas('user', function($q) use ($search) {
            $q->where('name','like',"%$search%")
              ->orWhere('email','like',"%$search%");
        });
    }

    $attendances = $query->latest('date')->paginate(15);

    return view('admin.employee.attendance_view', compact(
    'attendances',
    'filter',
    'start_date',
    'end_date'
));
}
}
