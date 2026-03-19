<x-app-layout>

<style>

/* PAGE */

.page-wrap{
padding:30px;
background:#f8fafc;
font-family:Inter,Segoe UI;
}

/* TITLE */

.page-title{

font-size:22px;
font-weight:700;
margin-bottom:20px;

}


/* EMPTY */

.empty{

background:white;
padding:20px;
border-radius:12px;
box-shadow:0px 5px 15px rgba(0,0,0,0.05);

}


/* CARD */

.request-card{

background:white;
border-radius:16px;
padding:20px;
margin-bottom:20px;
box-shadow:0px 8px 25px rgba(0,0,0,0.06);

}


/* HEADER */

.request-header{

display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
margin-bottom:15px;

}

.employee{

font-size:18px;
font-weight:700;

}

.amount{

font-size:18px;
font-weight:700;
color:#2563eb;

}


/* INFO ROW */

.info-row{

display:flex;
gap:30px;
margin-bottom:15px;
flex-wrap:wrap;

}

.info{

color:#475569;

}


/* BUTTONS */

.actions{

display:flex;
gap:10px;
flex-wrap:wrap;

}


.btn{

border:none;
padding:10px 18px;
border-radius:8px;
cursor:pointer;
font-weight:600;
font-size:14px;

}

.approve{

background:#16a34a;
color:white;

}

.reject{

background:#dc2626;
color:white;

}

.reason{

padding:8px;
border-radius:6px;
border:1px solid #ddd;

}

.expense-table a{
    text-decoration:none;
    padding:4px 8px;
    background:#e9f7fb;
    border-radius:5px;
    font-size:12px;
}

.expense-table a:hover{
    background:#17a2b8;
    color:white;
}


/* ITEMS TABLE */

.items-table{

width:100%;
margin-top:15px;
border-collapse:collapse;

}

.items-table th{

background:#2563eb;
color:white;
padding:10px;
font-size:14px;

}

.items-table td{

padding:10px;
border-bottom:1px solid #eee;
font-size:14px;
color: black;
background-color: white;

}

.items-table tr:hover{

background:#f1f5f9;

}


/* MOBILE */

@media(max-width:768px){

.request-header{

flex-direction:column;
align-items:flex-start;
gap:10px;

}

.info-row{

flex-direction:column;
gap:5px;

}

.items-table{

font-size:12px;

}

}

</style>


<div class="page-wrap">

<div class="page-title">

🚗 Pending Conveyance Requests

</div>


@if($requests->count() == 0)

<div class="empty">

No pending requests.

</div>

@else


@foreach($requests as $request)


<div class="request-card">


<div class="request-header">

<div class="employee">

👤 {{ $request->user->name }}

</div>


<div class="amount">

₹{{ $request->total_amount }}

</div>

</div>



<div class="info-row">

<div class="info">
📅 From:
<strong>{{ $request->from_date }}</strong>
</div>

<div class="info">
📅 To:
<strong>{{ $request->to_date }}</strong>
</div>

</div>



<div class="actions">


<form method="POST"
action="{{ route('manager.conveyance.approve',$request->id) }}">

@csrf

<button class="btn approve">

✅ Approve

</button>

</form>



<form method="POST"
action="{{ route('manager.conveyance.reject',$request->id) }}">

@csrf

<input type="text"
name="reject_reason"
placeholder="Reject reason"
required
class="reason">


<button class="btn reject">

❌ Reject

</button>

</form>

</div>



<table class="items-table">

<tr>
<th>Date</th>
<th>From</th>
<th>To</th>
<th>Purpose</th>
<th>Mode</th>
<th>KM</th>
<th>Amount</th>
<th>Attachment</th>
</tr>


@foreach($request->items as $item)
<tr>
    <td>{{ $item->travel_date }}</td>
    <td>{{ $item->from_location }}</td>
    <td>{{ $item->to_location }}</td>
    <td>{{ $item->purpose }}</td>
    <td>{{ $item->mode_of_transport }}</td>
    <td>{{ $item->kilometer }}</td>
    <td>₹{{ $item->amount }}</td>

    <td>
        @if($item->attachment)
            <a href="{{ asset('storage/'.$item->attachment) }}" 
               target="_blank" 
               style="color:#17a2b8;font-weight:600;">
               View 📎
            </a>
        @else
            —
        @endif
    </td>
</tr>
@endforeach

</table>


</div>

@endforeach


@endif


</div>


</x-app-layout>