<x-app-layout>

<style>

.page{
padding:30px;
background:#f8fafc;
min-height:100vh;
font-family:Inter, sans-serif;
}

.title{
font-size:26px;
font-weight:700;
margin-bottom:25px;
color:#991b1b;
}

.filter-box{
background:white;
padding:15px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.05);
margin-bottom:25px;
border:1px solid #fecaca;
}

.card{
background:white;
padding:18px;
border-radius:14px;
margin-bottom:18px;
box-shadow:0 10px 25px rgba(0,0,0,0.05);
border-left:5px solid #dc2626;
}

.header{
display:flex;
justify-content:space-between;
margin-bottom:10px;
}

.amount{
font-weight:700;
font-size:18px;
color:#dc2626;
}

.month-title{
font-size:20px;
font-weight:600;
margin:30px 0 10px 0;
color:#7f1d1d;
}

.status{
padding:4px 10px;
border-radius:20px;
font-size:12px;
font-weight:600;
}

.submitted{background:#fef3c7;color:#92400e;}
.manager_approved{background:#dbeafe;color:#1e3a8a;}
.accountant_approved{background:#dcfce7;color:#166534;}
.paid{background:#bbf7d0;color:#065f46;}
.rejected{background:#fecaca;color:#7f1d1d;}

.meta{
font-size:13px;
color:#64748b;
margin-top:5px;
}

.item{
background:#fef2f2;
padding:8px;
border-radius:8px;
margin-top:6px;
font-size:13px;
}

.pdf-btn{
background:#dc2626;
color:white;
padding:6px 12px;
border-radius:6px;
font-size:12px;
text-decoration:none;
}

.pdf-btn:hover{
background:#b91c1c;
}

</style>


<div class="page">

<div class="title">
💼 My Conveyance History
</div>


<div class="filter-box">

<form method="GET" action="{{ route('employee.conveyance.history') }}"
style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">

<select name="month" style="padding:8px;border:1px solid #ddd;border-radius:6px;">
<option value="">Select Month</option>

@foreach(range(1,12) as $m)
<option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>
{{ date('F', mktime(0,0,0,$m,1)) }}
</option>
@endforeach

</select>

<select name="year" style="padding:8px;border:1px solid #ddd;border-radius:6px;">
<option value="">Year</option>

@foreach(range(date('Y'), date('Y')-5) as $y)
<option value="{{ $y }}" {{ request('year')==$y?'selected':'' }}>
{{ $y }}
</option>
@endforeach

</select>

<button type="submit"
style="background:#dc2626;color:white;padding:8px 16px;border:none;border-radius:6px;">
Filter
</button>

<a href="{{ route('employee.conveyance.history') }}"
style="background:#e5e7eb;padding:8px 16px;border-radius:6px;text-decoration:none;color:black;">
Reset
</a>

</form>

</div>


@php
$grouped = $requests->groupBy(function($item){
return \Carbon\Carbon::parse($item->from_date)->format('F Y');
});
@endphp


@forelse($grouped as $month => $records)

<div class="month-title">
📅 {{ $month }}
</div>


@foreach($records as $req)

<div class="card">

<div class="header">

<div class="amount">
₹ {{ number_format($req->total_amount,2) }}
</div>

<div>
<span class="status {{ $req->status }}">
{{ strtoupper(str_replace('_',' ',$req->status)) }}
</span>
</div>

</div>


<div class="meta">
From: {{ $req->from_date }} | To: {{ $req->to_date }}
</div>

<div class="meta">
Paid Amount: ₹ {{ number_format($req->paid_amount ?? 0,2) }}
</div>

<div class="meta">
Pending Amount: ₹ {{ number_format($req->pending_amount,2) }}
</div>

@if($req->payment_date)
<div class="meta">
Payment Date: {{ $req->payment_date }}
</div>
@endif

@if($req->rejected_reason)
<div class="meta" style="color:#b91c1c;">
Reject Reason: {{ $req->rejected_reason }}
</div>
@endif


<div style="margin-top:10px;">
<a href="{{ route('employee.conveyance.pdf',$req->id) }}" class="pdf-btn">
⬇ Download PDF
</a>
</div>


<hr style="margin:12px 0;">


<strong>Items:</strong>

@foreach($req->items as $item)

<div class="item">

📅 {{ $item->travel_date }}

|

{{ $item->from_location }}
→
{{ $item->to_location }}

|

₹ {{ number_format($item->amount,2) }}

@if($item->attachment)
<br>
<a href="{{ asset('storage/'.$item->attachment) }}" target="_blank">
📎 View Attachment
</a>
@endif

</div>

@endforeach

</div>

@endforeach

@empty

<p>No conveyance record found.</p>

@endforelse

</div>

</x-app-layout>