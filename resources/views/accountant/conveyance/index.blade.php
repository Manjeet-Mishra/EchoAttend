<x-app-layout>

<style>
.page-container{
padding:30px;
background:#f8fafc;
font-family:Inter,Segoe UI,sans-serif;
min-height:100vh;
}

.section-title{
font-size:20px;
font-weight:700;
margin:40px 0 20px 0;
display:flex;
align-items:center;
gap:10px;
color:#0f172a;
}

.request-card{
background:white;
border-radius:16px;
padding:22px 25px;
margin-bottom:25px;
box-shadow:0 10px 30px rgba(0,0,0,0.06);
border:1px solid #e2e8f0;
}

.card-header{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
margin-bottom:10px;
}

.employee-name{
font-size:16px;
font-weight:700;
color:#0f172a;
}

.total-amount{
font-size:18px;
font-weight:700;
color:#2563eb;
}

.meta{
font-size:13px;
color:#64748b;
margin-bottom:8px;
}

.status-badge{
padding:6px 14px;
border-radius:20px;
font-size:12px;
font-weight:600;
display:inline-block;
margin-bottom:10px;
}

.badge-yellow{ background:#fef9c3; color:#854d0e; }
.badge-green{ background:#dcfce7; color:#166534; }
.badge-blue{ background:#dbeafe; color:#1e3a8a; }

.item-box{
background:#f1f5f9;
padding:10px;
border-radius:10px;
margin-top:6px;
font-size:13px;
}

.actions{
margin-top:15px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

.btn{
border:none;
padding:8px 16px;
border-radius:8px;
font-size:13px;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.btn-approve{ background:#16a34a; color:white; }
.btn-reject{ background:#dc2626; color:white; }
.btn-paid{ background:#2563eb; color:white; }

input, textarea{
padding:6px 8px;
border:1px solid #cbd5e1;
border-radius:6px;
font-size:13px;
width:100%;
margin-top:5px;
}

@media(max-width:768px){
.actions{ flex-direction:column; }
.btn{ width:100%; }
}
</style>

<div class="page-container">

{{-- ========================= --}}
{{-- SECTION 1 --}}
{{-- ========================= --}}
<div class="section-title">🟡 Manager Approved (Pending Accountant)</div>

@foreach($managerApproved as $req)

<div class="request-card">

<div class="card-header">
<div class="employee-name">👤 {{ $req->user->name }}</div>
<div class="total-amount">₹ {{ number_format($req->total_amount,2) }}</div>
</div>

<div class="meta">
From: {{ $req->from_date }} |
To: {{ $req->to_date }}
</div>

<span class="status-badge badge-yellow">Pending Accountant</span>

{{-- Items Detail --}}
@foreach($req->items as $item)
<div class="item-box">
📅 {{ $item->travel_date }} |
{{ $item->from_location }} → {{ $item->to_location }} |
₹ {{ number_format($item->amount,2) }}

@if($item->attachment)
<br>
<a href="{{ asset('storage/'.$item->attachment) }}" 
   target="_blank" 
   style="color:#2563eb;font-weight:600;">
   📎 View Attachment
</a>
@endif

</div>
@endforeach

<div class="actions">

<form method="POST" action="{{ route('accountant.conveyance.approve',$req->id) }}">
@csrf
<button class="btn btn-approve">Approve</button>
</form>

<form method="POST" action="{{ route('accountant.conveyance.reject',$req->id) }}">
@csrf
<textarea name="reason" placeholder="Enter reject reason" required></textarea>
<button class="btn btn-reject">Reject</button>
</form>

</div>

</div>

@endforeach



{{-- ========================= --}}
{{-- SECTION 2 --}}
{{-- ========================= --}}
<div class="section-title">🟢 Accountant Approved (Payment Pending)</div>

@foreach($accountantApproved as $req)

<div class="request-card">

<div class="card-header">
<div class="employee-name">👤 {{ $req->user->name }}</div>
<div class="total-amount">₹ {{ number_format($req->total_amount,2) }}</div>
</div>

<div class="meta">
Approved On: {{ $req->accountant_approved_at }}
</div>

<span class="status-badge badge-green">Payment Pending</span>

<p><strong>Pending Amount:</strong> ₹ {{ number_format($req->pending_amount,2) }}</p>

<form method="POST" action="{{ route('accountant.conveyance.paid',$req->id) }}">
@csrf
<label>Enter Paid Amount</label>
<input type="number" step="0.01" name="paid_amount" required>
<button class="btn btn-paid" style="margin-top:10px;">Mark Paid</button>
</form>

</div>

@endforeach



{{-- ========================= --}}
{{-- SECTION 3 --}}
{{-- ========================= --}}
<div class="section-title">🔵 Paid</div>

@foreach($paidRequests as $req)

<div class="request-card">

<div class="card-header">
<div class="employee-name">👤 {{ $req->user->name }}</div>
<div class="total-amount">₹ {{ number_format($req->total_amount,2) }}</div>
</div>

<span class="status-badge badge-blue">Payment Completed</span>

<div class="meta">
Paid Amount: ₹ {{ number_format($req->paid_amount,2) }} <br>
Payment Date: {{ $req->payment_date }} <br>
Paid By: {{ optional($req->paidBy)->name }}
</div>

</div>

@endforeach

</div>

</x-app-layout>