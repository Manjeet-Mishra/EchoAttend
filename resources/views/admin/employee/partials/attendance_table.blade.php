{{-- resources/views/admin/employee/partials/attendance_table.blade.php --}}

<table>
    <thead>
        <tr>
            <th class="center">Photo</th>
            <th>Name</th>
            <th>Date</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Location</th>
            <th>Auto/Manual</th>
            <th>Status</th>
            @if(Auth::user()->role === 'admin')
                <th>Update</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @forelse($attendances ?? [] as $a)
            <tr>
                <td class="center">
                    @if($a->checkin_photo || $a->checkout_photo)
                        <div class="thumb-container">
                            @if($a->checkin_photo)
                                <img src="{{ asset('storage/'.$a->checkin_photo) }}" alt="Check-in" class="thumb" onclick="openModal(['{{ asset('storage/'.$a->checkin_photo) }}','{{ $a->checkout_photo ? asset('storage/'.$a->checkout_photo) : '' }}'])">
                            @endif
                            @if(!$a->is_auto_checkout && $a->checkout_photo)
    <img src="{{ asset('storage/'.$a->checkout_photo) }}" alt="Check-out" class="thumb" onclick="openModal(['{{ $a->checkin_photo ? asset('storage/'.$a->checkin_photo) : '' }}','{{ asset('storage/'.$a->checkout_photo) }}'])">
@endif

                        </div>
                    @else
                        <div class="small muted">No photo</div>
                    @endif
                </td>
                <td>
                    <div><strong>{{ $a->user->name }}</strong></div>
                    <div class="small muted">{{ $a->user->email }}</div>
                </td>
                <td>{{ \Illuminate\Support\Carbon::parse($a->date)->format('Y-m-d') }}</td>
                <td>{{ optional($a->checkin_time)->format('H:i') ?? '-' }}</td>
                <td>{{ optional($a->checkout_time)->format('H:i') ?? '-' }}</td>
                <td>
                    @if(!empty($a->checkin_lat) && !empty($a->checkin_lng))
                        <a class="location-link" target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ $a->checkin_lat }},{{ $a->checkin_lng }}">Check-in</a>
                    @else
                        <span class="muted">—</span>
                    @endif
                    <br>
                    @if(!$a->is_auto_checkout && !empty($a->checkout_lat) && !empty($a->checkout_lng))
    <a class="location-link" target="_blank"
       href="https://www.google.com/maps/search/?api=1&query={{ $a->checkout_lat }},{{ $a->checkout_lng }}">
       Check-out
    </a>
@elseif($a->is_auto_checkout)
    <span class="muted">Auto checkout</span>
@endif

                </td>
                <td class="center">{{ ($a->auto_checkout ?? false) ? 'Auto' : 'Manual' }}</td>
                <td>{{ ucfirst($a->status ?? '-') }}</td>

                @if(Auth::user()->role === 'admin')
                    <td>
                        <form action="{{ route('admin.attendance.update', $a->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()" style="padding:5px; border-radius:6px; background:#1e293b; color:#fff;">
                                <option value="present" {{ $a->status == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ $a->status == 'absent' ? 'selected' : '' }}>Absent</option>
                            </select>
                        </form>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="9" class="center muted">No attendance records found for this period.</td></tr>
        @endforelse
    </tbody>
</table>

<div style="margin-top:12px;">
    {{ $attendances->links() }}
</div>
