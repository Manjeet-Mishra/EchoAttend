<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WeekOff;
use App\Models\ShiftGroup;
use Illuminate\Support\Facades\Auth;

class CalManageController extends Controller
{
    /**
     * Display all week offs for the logged-in admin's company, optionally filtered by group.
     */
    public function index(Request $request)
    {
        $companyCode = Auth::user()->company_code;

        // Fetch all groups for this company
        $groups = ShiftGroup::where('company_code', $companyCode)->get();

        // Optional filter by group_id
        $query = WeekOff::where('company_code', $companyCode)->with(['addedBy', 'group']);

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        $weekOffs = $query->orderBy('date', 'asc')->get();

        return view('admin.calmanage', compact('weekOffs', 'groups'));

    }

    /**
     * Store a new week off (company & group specific).
     */
    public function store(Request $request)
    {
        $companyCode = Auth::user()->company_code;

        $request->validate([
            'date' => 'required|date',
            'day' => 'required|string',
            'occasion' => 'required|string|max:100',
            'group_id' => 'required|exists:shift_groups,id',
        ]);

        // Ensure no duplicate date for the same company & group
        $exists = WeekOff::where('company_code', $companyCode)
                        ->where('group_id', $request->group_id)
                        ->where('date', $request->date)
                        ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'error',
                'message' => 'This date already exists for the selected group.',
            ], 422);
        }

        $weekOff = WeekOff::create([
            'date' => $request->date,
            'day' => $request->day,
            'occasion' => $request->occasion,
            'company_code' => $companyCode,
            'added_by' => Auth::id(),
            'group_id' => $request->group_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Week off added successfully.',
            'id' => $weekOff->id,
        ]);
    }

    /**
     * Update an existing week off.
     */
    public function update(Request $request, $id)
    {
        $companyCode = Auth::user()->company_code;

        $request->validate([
            'occasion' => 'required|string|max:100',
        ]);

        $weekOff = WeekOff::where('company_code', $companyCode)->findOrFail($id);
        $weekOff->update(['occasion' => $request->occasion]);

        return response()->json([
            'status' => 'success',
            'message' => 'Week off updated successfully.',
        ]);
    }

    /**
     * Delete a week off (company-specific).
     */
    public function destroy($id)
    {
        $companyCode = Auth::user()->company_code;

        $weekOff = WeekOff::where('company_code', $companyCode)->findOrFail($id);
        $weekOff->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Week off deleted successfully.',
        ]);
    }

    /**
     * Reset all week offs for this company (optional group filter).
     */
    public function reset(Request $request)
    {
        $companyCode = Auth::user()->company_code;

        $query = WeekOff::where('company_code', $companyCode);

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        $query->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'All week offs cleared for the selected group/company.',
        ]);
    }

    /**
     * Undo last added week off by ID.
     */
    public function undoLast($id)
    {
        $companyCode = Auth::user()->company_code;

        $weekOff = WeekOff::where('company_code', $companyCode)->find($id);
        if (!$weekOff) {
            return response()->json([
                'status' => 'error',
                'message' => 'No record found to undo.',
            ]);
        }

        $weekOff->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Last added week off undone successfully.',
        ]);
    }
}
