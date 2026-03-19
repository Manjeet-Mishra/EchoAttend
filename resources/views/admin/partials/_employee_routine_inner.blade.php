{{-- resources/views/admin/partials/_employee_routine_inner.blade.php --}}
<div style="background:#fff; border-radius:8px; padding:18px; border:1px solid #eee; width:max-content; min-width:100%;">

    {{-- Employee Info --}}
    <h3 style="font-weight:600; margin-bottom:12px;">👤 Employee Info</h3>
    <div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:16px;">
        <div><strong>Name:</strong> {{ $employee->name }}</div>
        <div><strong>Email:</strong> {{ $employee->email }}</div>
        <div><strong>Company Code:</strong> {{ $employee->company_code }}</div>
    </div>

    <hr style="border:none; border-top:1px solid #f0f0f0; margin:12px 0;">

    {{-- ✅ Scrollable Table --}}
    <div style="overflow-x:auto; overflow-y:auto; max-height:60vh; border:1px solid #ddd; border-radius:6px;">
        <table id="routineTable" style="border-collapse:collapse; min-width:1300px; width:auto; white-space:nowrap;">
            <thead>
                <tr style="background:#f3f4f6;">
                    <th style="padding:10px; border:1px solid #e5e7eb;">#</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Visit Date</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Site Name</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Check-in Time</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Check-out Time</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Location & Images (In / Out)</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Status</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Description</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">IP Address</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Device Info</th>
                    <th style="padding:10px; border:1px solid #e5e7eb;">Validation Flag</th>
                </tr>
            </thead>
            <tbody>
                @foreach($routines as $index => $routine)
                <tr>
                    <td style="padding:10px; border:1px solid #eee;">{{ $index + 1 }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ \Carbon\Carbon::parse($routine->visit_date)->format('d M Y') }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->site_name ?? '—' }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->in_time ? \Carbon\Carbon::parse($routine->in_time)->format('h:i A') : '—' }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->out_time ? \Carbon\Carbon::parse($routine->out_time)->format('h:i A') : '—' }}</td>

                    {{-- ✅ Combined Location + Images --}}
                    <td style="padding:10px; border:1px solid #eee;">
                        {{-- Location In --}}
                        <div>
                            <strong>In:</strong>
                            @if($routine->location_in)
                                <a href="https://www.google.com/maps?q={{ urlencode($routine->location_in) }}" 
                                   target="_blank" style="color:#007bff; text-decoration:none;">Map</a>
                            @else
                                —
                            @endif
                            @if($routine->in_image)
                                <a href="{{ asset('storage/'.$routine->in_image) }}" target="_blank" style="margin-left:6px;">🖼️</a>
                            @endif
                        </div>

                        {{-- Location Out --}}
                        <div style="margin-top:6px;">
                            <strong>Out:</strong>
                            @if($routine->location_out)
                                <a href="https://www.google.com/maps?q={{ urlencode($routine->location_out) }}" 
                                   target="_blank" style="color:#007bff; text-decoration:none;">Map</a>
                            @else
                                —
                            @endif
                            @if($routine->out_image)
                                <a href="{{ asset('storage/'.$routine->out_image) }}" target="_blank" style="margin-left:6px;">🖼️</a>
                            @endif
                        </div>
                    </td>

                    {{-- ✅ Status --}}
                    <td style="padding:10px; border:1px solid #eee;">
                        @if($routine->status === 'approved') ✅ Approved
                        @elseif($routine->status === 'pending') ⏳ Pending
                        @elseif($routine->status === 'rejected') ❌ Rejected
                        @else — @endif
                    </td>

                    {{-- ✅ Remaining Columns --}}
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->description ?? '—' }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->ip_address ?? '—' }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->device_info ?? '—' }}</td>
                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->validation_flag ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
