<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ConveyanceRequest;
use App\Models\ConveyanceItem;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ConveyanceController extends Controller
{

/* =========================================================
   STORE CONVEYANCE
========================================================= */

public function store(Request $request)
{
    $request->validate([
        'items' => 'required|array',

        'items.*.travel_date' => 'required|date',
        'items.*.from_location' => 'required',
        'items.*.to_location' => 'required',
        'items.*.purpose' => 'required',
        'items.*.mode_of_transport' => 'required',

        'items.*.kilometer' => 'nullable|numeric',
        'items.*.amount' => 'required|numeric',
        'items.*.attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    $total = 0;

    foreach ($request->items as $item) {

        if ($item['mode_of_transport'] === 'Booking' && empty($item['attachment'])) {
            return back()->withErrors(['Booking mode requires bill attachment'])->withInput();
        }

        if ($item['mode_of_transport'] === 'Own Vehicle') {
            $km = $item['kilometer'] ?? 0;
            if ($item['amount'] != $km * 2.5) {
                return back()->withErrors(['Own Vehicle amount must be KM × 2.5'])->withInput();
            }
        }

        $total += $item['amount'];
    }

    $userRole = auth()->user()->role;
    $status = 'submitted';

    if ($userRole === 'manager') {
        $status = 'manager_approved';
    }

    $conveyance = ConveyanceRequest::create([
        'user_id' => Auth::id(),
        'type' => 'local',
        'total_amount' => $total,
        'status' => $status
    ]);

    foreach ($request->items as $item) {

        $filePath = null;

        if (isset($item['attachment']) && $item['attachment'] instanceof \Illuminate\Http\UploadedFile) {

            $folder = public_path('storage/bills');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $filename = time().'_'.$item['attachment']->getClientOriginalName();
            $item['attachment']->move($folder, $filename);

            $filePath = 'bills/'.$filename;
        }

        ConveyanceItem::create([
            'conveyance_request_id' => $conveyance->id,
            'travel_date' => $item['travel_date'],
            'from_location' => $item['from_location'],
            'to_location' => $item['to_location'],
            'purpose' => $item['purpose'],
            'mode_of_transport' => $item['mode_of_transport'],
            'kilometer' => $item['kilometer'] ?? null,
            'amount' => $item['amount'],
            'attachment' => $filePath,
            'locked' => 1
        ]);
    }

    // 🔥 Redirect with PDF trigger
    return redirect()
        ->route('convenience.local')
        ->with('success', 'Conveyance submitted successfully.')
        ->with('download_pdf', $conveyance->id);
}


/* =========================================================
   DOWNLOAD PDF
========================================================= */

public function downloadPdf($id)
{
    $conveyance = ConveyanceRequest::with(['items','user'])
        ->findOrFail($id);

    $pdf = Pdf::loadView('pdf.conveyance', [
        'user' => $conveyance->user,
        'items' => $conveyance->items,
        'total' => $conveyance->total_amount,
        'request' => $conveyance
    ]);

    return $pdf->download('conveyance_'.$id.'.pdf');
}


/* =========================================================
   ACCOUNTANT DASHBOARD
========================================================= */

public function accountantIndex()
{
    $managerApproved = ConveyanceRequest::with('user')
        ->where('status', 'manager_approved')
        ->latest()
        ->get();

    $accountantApproved = ConveyanceRequest::with('user')
        ->where('status', 'accountant_approved')
        ->latest()
        ->get();

    $paidRequests = ConveyanceRequest::with(['user','paidBy'])
        ->where('status', 'paid')
        ->latest()
        ->get();

    return view('accountant.conveyance.index', compact(
        'managerApproved',
        'accountantApproved',
        'paidRequests'
    ));
}


/* =========================================================
   ACCOUNTANT APPROVE
========================================================= */

public function accountantApprove($id)
{
    $req = ConveyanceRequest::findOrFail($id);

    if ($req->status !== 'manager_approved') {
        return back()->with('error','Invalid workflow state.');
    }

    $req->update([
        'status' => 'accountant_approved',
        'accountant_id' => auth()->id(),
        'accountant_approved_at' => now(),
        'rejected_reason' => null
    ]);

    return back()->with('success','Approved by accountant.');
}


/* =========================================================
   ACCOUNTANT REJECT
========================================================= */

public function accountantReject(Request $request, $id)
{
    $request->validate([
        'reason' => 'required|string'
    ]);

    $req = ConveyanceRequest::findOrFail($id);

    $req->update([
        'status' => 'rejected',
        'rejected_reason' => $request->reason,
        'accountant_id' => auth()->id()
    ]);

    return back()->with('success','Rejected with reason.');
}


/* =========================================================
   MARK PAID
========================================================= */

public function markPaid(Request $request, $id)
{
    $request->validate([
        'paid_amount' => 'required|numeric|min:0'
    ]);

    $req = ConveyanceRequest::findOrFail($id);

    if ($req->status !== 'accountant_approved') {
        return back()->with('error','Not approved yet.');
    }

    $req->update([
        'status' => 'paid',
        'paid_amount' => $request->paid_amount,
        'payment_date' => now(),
        'paid_by' => auth()->id()
    ]);

    return back()->with('success','Payment recorded successfully.');
}


/* =========================================================
   EMPLOYEE HISTORY
========================================================= */

public function employeeHistory(Request $request)
{
    $query = ConveyanceRequest::with(['items','paidBy'])
        ->where('user_id', auth()->id());

    if ($request->filled('date')) {
        $query->whereHas('items', function($q) use ($request) {
            $q->whereDate('travel_date', $request->date);
        });
    }

    $requests = $query->latest()->get();

    return view('employee.conveyance.history', compact('requests'));
}

}