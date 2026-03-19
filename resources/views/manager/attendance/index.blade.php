<style>
/* Same container styling as before */
.attendance-container {
    max-width: 1100px;
    margin: 20px auto;
    padding: 18px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* Location link styling */
.location-link {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    background: #eef2ff;
    color: #1e3a8a;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    border: 1px solid rgba(30,58,138,0.08);
}
.location-link:hover {
    background: #e0e7ff;
    text-decoration: underline;
}

/* Filter Bar */
.filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}
.filter-btn {
    padding: 8px 14px;
    background: #2563eb;
    color: #fff;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    border: none;
}
.filter-btn:hover {
    background:#1e40af;
}

/* Custom Date Inputs */
.filter-bar input {
    padding: 8px 12px;
    border-radius:6px;
    border:1px solid #d1d5db;
}

/* Table */
.attendance-container table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.9rem;
}
.attendance-container th, .attendance-container td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
    text-align: center;
}
.attendance-container thead {
    background:#f3f4f6;
}
.image-thumb {
    width: 55px;
    height: 55px;
    border-radius: 6px;
    object-fit: cover;
    border:1px solid #ddd;
}
.location {
    font-size: 0.8rem;
    color:#374151;
}

/* Responsive */
@media (max-width: 768px) {
    .attendance-container table {
        font-size: 0.75rem;
    }
    .image-thumb {
        width: 45px;
        height: 45px;
    }
}
</style>


<div class="attendance-container">

    <!-- Back Button -->
    <button onclick="history.back()" class="filter-btn" style="margin-bottom:15px;">
        ← Back
    </button>

    <!-- EMPLOYEE DROPDOWN -->
    <select onchange="location=this.value;" 
        style="width:100%; padding:10px; border-radius:8px; margin-bottom:15px;">
        <option value="{{ route('manager.attendance') }}">Select Employee</option>
        @foreach($team as $emp)
            <option value="{{ route('manager.attendance',['employee_id'=>$emp->id]) }}"
                {{ ($employeeId ?? '') == $emp->id ? 'selected' : '' }}>
                {{ $emp->name }}
            </option>
        @endforeach
    </select>


    <!-- FILTER BAR -->
    <div class="filter-bar">
        <a href="{{ request()->fullUrlWithQuery(['filter'=>'today']) }}">
            <button class="filter-btn">Today</button>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['filter'=>'yesterday']) }}">
            <button class="filter-btn">Yesterday</button>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['filter'=>'this_month']) }}">
            <button class="filter-btn">This Month</button>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['filter'=>'last_month']) }}">
            <button class="filter-btn">Last Month</button>
        </a>

        <!-- Custom Date -->
        <form method="GET" style="display:flex; gap:10px;">
            <input type="hidden" name="employee_id" value="{{ $employeeId ?? '' }}">
            <input type="date" name="from" required>
            <input type="date" name="to" required>
            <button class="filter-btn">Apply</button>
        </form>
        
        <a href="{{ route('manager.attendance', ['employee_id' => $employeeId ?? null]) }}">
    <button type="button" class="filter-btn" style="background:#6b7280;">
        Reset
    </button>
</a>

    </div>


    <!-- ATTENDANCE TABLE -->
    @if($attendance && $attendance->count())
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
                <th>In Image</th>
                <th>Out Image</th>
                <th>Check-In Time</th>
                <th>Check-Out Time</th>
                <th>In Location</th>
                <th>Out Location</th>
            </tr>
        </thead>

        <tbody>

            @foreach($attendance as $att)
            <tr>
    <td>{{ $att->date }}</td>

    <td>
        <span class="badge {{ $att->status }}">
            {{ ucfirst($att->status) }}
        </span>
    </td>

    <!-- Check-in Photo -->
    <td>
        @if($att->checkin_photo)
    <img src="{{ asset('storage/'.$att->checkin_photo) }}" class="image-thumb">
@else
    -
@endif

    </td>

    <!-- Check-out Photo -->
    <td>
        @if($att->checkout_photo)
    <img src="{{ asset('storage/'.$att->checkout_photo) }}" class="image-thumb">
@else
    -
@endif

    </td>

    <!-- Check-in Time -->
    <td>{{ $att->checkin_time ?? '-' }}</td>

    <!-- Check-out Time -->
    <td>{{ $att->checkout_time ?? '-' }}</td>

    <!-- Check-in Location -->
    <!-- Check-in Location -->
<td class="location">
    @if($att->checkin_lat && $att->checkin_lng)
        @php
            $inLat = $att->checkin_lat;
            $inLng = $att->checkin_lng;
            $inQuery = $inLat . ',' . $inLng;
            $inMapUrl = "https://www.google.com/maps/search/?api=1&query={$inQuery}";
        @endphp

        <a href="{{ $inMapUrl }}"
           class="location-link"
           target="_blank"
           rel="noopener noreferrer"
           title="Coordinates: {{ $inQuery }}">
           Location In
        </a>
    @else
        -
    @endif
</td>

<!-- Check-out Location -->
<td class="location">
    @if($att->checkout_lat && $att->checkout_lng)
        @php
            $outLat = $att->checkout_lat;
            $outLng = $att->checkout_lng;
            $outQuery = $outLat . ',' . $outLng;
            $outMapUrl = "https://www.google.com/maps/search/?api=1&query={$outQuery}";
        @endphp

        <a href="{{ $outMapUrl }}"
           class="location-link"
           target="_blank"
           rel="noopener noreferrer"
           title="Coordinates: {{ $outQuery }}">
           Location Out
        </a>
    @else
        -
    @endif
</td>

</tr>

            @endforeach

        </tbody>
    </table>
    @else
        <p style="text-align:center; margin-top:20px;">No attendance data found.</p>
    @endif
</div>
