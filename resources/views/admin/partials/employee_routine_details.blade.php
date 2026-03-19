{{-- resources/views/admin/employee_routine_details.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $employee->name }} — Routine Details
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/80 backdrop-blur-md overflow-hidden shadow-lg sm:rounded-2xl p-6 border border-gray-200">
                
                {{-- 👤 Employee Info --}}
                <h3 style="font-weight:600; margin-bottom:12px;">👤 Employee Info</h3>
                <div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:16px;">
                    <div><strong>Name:</strong> {{ $employee->name }}</div>
                    <div><strong>Email:</strong> {{ $employee->email }}</div>
                    <div><strong>Company Code:</strong> {{ $employee->company_code }}</div>
                </div>

                <hr style="border:none; border-top:1px solid #e5e7eb; margin:16px 0;">

                {{-- 📅 Routine History --}}
                <h3 style="font-weight:600; margin-bottom:12px;">📅 Routine / Site Visit History</h3>

                @if($routines->count() > 0)
                    <div style="overflow-x:auto; overflow-y:auto; max-height:65vh; border:1px solid #ddd; border-radius:8px;">
                        <table style="border-collapse:collapse; min-width:1300px; width:auto; white-space:nowrap;">
                            <thead style="background:#f3f4f6;">
                                <tr>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">#</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Visit Date</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Site Name</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Check-in Time</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Check-out Time</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Location & Images (In / Out)</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Document</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Status</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Description</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">IP Address</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Device Info</th>
                                    <th style="padding:10px; border:1px solid #e5e7eb;">Validation Flag</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($routines as $index => $routine)
                                <tr style="border-bottom:1px solid #f1f1f1;">
                                    <td style="padding:10px; border:1px solid #eee;">{{ $index + 1 }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ \Carbon\Carbon::parse($routine->visit_date)->format('d M Y') }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->site_name ?? '—' }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->in_time ? \Carbon\Carbon::parse($routine->in_time)->format('h:i A') : '—' }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->out_time ? \Carbon\Carbon::parse($routine->out_time)->format('h:i A') : '—' }}</td>

                                    {{-- ✅ Combined Location + Image --}}
                                    <td style="padding:10px; border:1px solid #eee;">
                                        {{-- Location In --}}
                                        <div>
                                            <strong>In:</strong>
                                            @if($routine->location_in)
                                                <a href="https://www.google.com/maps?q={{ urlencode($routine->location_in) }}" 
                                                   target="_blank" style="color:#2563eb; text-decoration:none;">Map</a>
                                            @else — @endif
                                            @if($routine->in_image)
                                                <a href="{{ asset('storage/'.$routine->in_image) }}" target="_blank" style="margin-left:6px;">🖼️</a>
                                            @endif
                                        </div>
                                        {{-- Location Out --}}
                                        <div style="margin-top:6px;">
                                            <strong>Out:</strong>
                                            @if($routine->location_out)
                                                <a href="https://www.google.com/maps?q={{ urlencode($routine->location_out) }}" 
                                                   target="_blank" style="color:#2563eb; text-decoration:none;">Map</a>
                                            @else — @endif
                                            @if($routine->out_image)
                                                <a href="{{ asset('storage/'.$routine->out_image) }}" target="_blank" style="margin-left:6px;">🖼️</a>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    {{-- 📄 Document --}}
<td style="padding:10px; border:1px solid #eee; text-align:center;">
    @if($routine->doc_img)
        @php
            $ext = pathinfo($routine->doc_img, PATHINFO_EXTENSION);
        @endphp

        @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
            <a href="{{ asset('storage/'.$routine->doc_img) }}" target="_blank">
                <img src="{{ asset('storage/'.$routine->doc_img) }}" alt="Document" 
                     style="width:40px; height:40px; object-fit:cover; border-radius:6px; border:1px solid #ddd;">
            </a>
        @elseif(strtolower($ext) === 'pdf')
            <a href="{{ asset('storage/'.$routine->doc_img) }}" target="_blank"
               style="color:#2563eb; font-weight:600; text-decoration:none;">
               📄 View PDF
            </a>
        @else
            <span style="color:#6b7280;">Unknown File</span>
        @endif
    @else
        —
    @endif
</td>


                                    {{-- ✅ Status --}}
                                    <td style="padding:10px; border:1px solid #eee;">
                                        @if($routine->status === 'pending')
    <span style="color:#d97706; font-weight:600;">Pending ⏳</span>
@elseif($routine->status === 'done')
    <span style="color:#2563eb; font-weight:600;">Done ✔️</span>
@else
    <span style="color:#6b7280;">—</span>
@endif

                                    </td>

                                    {{-- ✅ Rest Columns --}}
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->description ?? '—' }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->ip_address ?? '—' }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->device_info ?? '—' }}</td>
                                    <td style="padding:10px; border:1px solid #eee;">{{ $routine->validation_flag ?? '—' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="color:#6b7280; font-style:italic;">No routine records found for this employee.</p>
                @endif

                {{-- 🔙 Back Button --}}
                <div style="margin-top:20px;">
                    <a href="{{ route('admin.employeeRoutine') }}" 
                       style="display:inline-block; background:#2563eb; color:white; padding:8px 16px; border-radius:6px; text-decoration:none;">
                        ← Back to Employee List
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
