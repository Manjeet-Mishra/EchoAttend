<?php

namespace App\Http\Controllers;

use App\Models\SiteVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EmployeeSiteVisitController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $targetUserId = $request->get('user_id');

        $query = SiteVisit::with('user')->orderBy('created_at', 'desc');

        if ($user->role === 'admin' && $targetUserId) {
            $query->where('user_id', $targetUserId);
        } else {
            $query->where('user_id', $user->id);
        }

        $visits = $query->get();

        return view('admin.employee.site_history', compact('visits', 'targetUserId'));
    }

    /**
     * 📸 Save uploaded photo or document
     */
    private function saveVisitFile($file, $prefix = 'sitevisit')
    {
        if (!$file) return null;

        $folder = public_path('storage/site_visit_photos');
        if (!is_dir($folder)) mkdir($folder, 0755, true);

        $filename = "{$prefix}_" . Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($folder, $filename);

        return "site_visit_photos/" . $filename;
    }

    /**
     * ✅ Handle Check-In
     */
    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $userId = ($user->role === 'admin' && $request->filled('user_id'))
            ? (int) $request->input('user_id')
            : $user->id;

        $request->validate([
            'in_image' => 'required|image|max:8192',
            'location_in' => 'required|string|max:255',
            'complain_number' => 'nullable|string|max:191',
            'description' => 'nullable|string|max:2000',
            'status' => 'nullable|string|max:255',
            'site_name' => 'nullable|string|max:255',
            'doc_img' => 'nullable|file|max:8192', // ✅ Allow document upload
        ]);

        try {
            $existing = SiteVisit::where('user_id', $userId)->whereNull('out_time')->first();
            if ($existing) {
                return response()->json(['status' => 'error', 'message' => 'Active visit already exists'], 409);
            }

            $imagePath = $this->saveVisitFile($request->file('in_image'), 'checkin');
            $docPath = $request->hasFile('doc_img')
                ? $this->saveVisitFile($request->file('doc_img'), 'document')
                : null;

            $visit = SiteVisit::create([
                'user_id' => $userId,
                'visit_date' => Carbon::now()->toDateString(),
                'in_time' => now(),
                'location_in' => $request->location_in,
                'in_image' => $imagePath,
                'doc_img' => $docPath, // ✅ Save document path
                'complain_number' => $request->complain_number,
                'description' => $request->description,
                'checkin_mode' => $request->checkin_mode ?? 'geofence',
                'device_info' => $request->device_info ?? $request->userAgent(),
                'site_name' => $request->site_name,
                'ip_address' => $request->ip(),
                'validation_flag' => $request->validation_flag ?? 'auto',
                'status' => in_array(strtolower($request->status), ['pending', 'done'])
    ? strtolower($request->status)
    : 'pending',

            ]);

            Log::info("✅ Check-In successful", ['user_id' => $userId, 'visit_id' => $visit->id]);

            return response()->json(['status' => 'success', 'message' => '✅ Checked In Successfully', 'visit_id' => $visit->id]);

        } catch (\Throwable $e) {
            Log::error("CheckIn error: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Server error while saving check-in'], 500);
        }
    }

    /**
     * ✅ Handle Check-Out
     */
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $userId = ($user->role === 'admin' && $request->filled('user_id'))
            ? (int) $request->input('user_id')
            : $user->id;

        $request->validate([
            'out_image' => 'required|image|max:8192',
            'location_out' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'status' => 'nullable|string|max:255',
            'doc_img' => 'nullable|file|max:8192', // ✅ Added for checkout too
        ]);

        try {
            $visit = SiteVisit::where('user_id', $userId)
                ->whereNull('out_time')
                ->first();

            if (!$visit) {
                return response()->json(['status' => 'error', 'message' => 'No active visit found'], 404);
            }

            $imagePath = $this->saveVisitFile($request->file('out_image'), 'checkout');
            $docPath = $request->hasFile('doc_img')
                ? $this->saveVisitFile($request->file('doc_img'), 'document')
                : $visit->doc_img;

            $visit->update([
                'out_time' => now(),
                'location_out' => $request->location_out,
                'out_image' => $imagePath,
                'doc_img' => $docPath, // ✅ Update if document uploaded
                'status' => in_array(strtolower($request->status), ['pending', 'done'])
    ? strtolower($request->status)
    : 'done',

                'complain_number' => $request->complain_number
                    ? $request->complain_number
                    : $visit->complain_number,
                'site_name' => $request->site_name
                    ? $request->site_name
                    : $visit->site_name,
                'description' => $request->description
                    ? $request->description
                    : $visit->description,
            ]);

            Log::info("✅ Check-Out successful", ['user_id' => $userId, 'visit_id' => $visit->id]);

            return response()->json(['status' => 'success', 'message' => '✅ Checked Out Successfully']);

        } catch (\Throwable $e) {
            Log::error("CheckOut error: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Server error while saving check-out'], 500);
        }
    }
}
