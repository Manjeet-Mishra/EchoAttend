<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; font-size:12px; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        table, th, td { border:1px solid #000; }
        th, td { padding:6px; text-align:left; }
        .title { text-align:center; font-size:16px; font-weight:bold; }
    </style>
</head>
<body>

<div class="title">LOCAL CONVEYANCE FORM</div>

<p><strong>Employee:</strong> {{ $user->name }}</p>
<p><strong>Date Range:</strong> {{ $request->from_date }} to {{ $request->to_date }}</p>

<table>
<tr>
<th>Date</th>
<th>From</th>
<th>To</th>
<th>Purpose</th>
<th>Mode</th>
<th>Amount</th>
</tr>

@foreach($items as $item)
<tr>
<td>{{ $item['travel_date'] }}</td>
<td>{{ $item['from_location'] }}</td>
<td>{{ $item['to_location'] }}</td>
<td>{{ $item['purpose'] }}</td>
<td>{{ $item['mode_of_transport'] }}</td>
<td>{{ $item['amount'] }}</td>
</tr>
@endforeach

</table>

<p><strong>Total:</strong> ₹ {{ $total }}</p>

</body>
</html>