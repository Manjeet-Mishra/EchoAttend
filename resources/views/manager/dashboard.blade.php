@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #eef2f3, #dfe9f3);
        min-height: 100vh;
    }

    .span-manager {
        color: #fff;
    }

    .metric-card {
        border: none;
        border-radius: 0;
        padding: 25px;
        transition: all 0.3s ease-in-out;
        background: #ffffff;
        box-shadow: 0 8px 18px rgba(0,0,0,0.08);
        cursor: pointer;
    }
    .metric-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .styled-card {
        border-radius: 0;
        border: none;
        padding: 2px;
        background: #ffffff;
        transition: 0.4s;
    }
    .styled-card:hover {
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    /* Attendance Block UI */
    video { border-radius:10px; border:2px solid #d1d5db; width:100%; max-width:360px; }
    .btn { padding:10px 20px; border-radius:8px; color:white; font-weight:600; cursor:pointer; }
    .btn-green { background:linear-gradient(90deg,#16a34a,#22c55e); }
    .btn-indigo { background:linear-gradient(90deg,#4f46e5,#6366f1); }

    #processing-overlay {
        display:none; position:absolute; top:0; left:0; width:100%; height:100%;
        background:rgba(0,0,0,0.6); z-index:999;
        justify-content:center; align-items:center; flex-direction:column;
        color:white; font-size:1.2rem;
    }
</style>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="dashboard-title">Manager Dashboard</h2>
        <span class="text-muted span-manager">Hello, {{ $manager->name }}</span>
    </div>

    {{-- Flash message --}}
    <div id="flash-message"></div>

    {{-- =============================
         MANAGER SELF ATTENDANCE
       ============================= --}}
    <div class="styled-card p-4 mb-4">
        <h5 class="fw-bold mb-3">Your Attendance</h5>

        @php
            $isCheckedIn = $attendance && $attendance->status === 'present' && is_null($attendance->checkout_time);
        @endphp

        <div class="mb-3">
            <strong>Today:</strong> {{ now()->toDateString() }} <br>
            <strong>Status:</strong> <span id="status-text">{{ optional($attendance)->status ?? '—' }}</span><br>
            <strong>Check-in:</strong> <span id="checkin-text">
                {{ optional($attendance)->checkin_time ? $attendance->checkin_time->format('H:i') : '—' }}
            </span><br>
            <strong>Check-out:</strong> <span id="checkout-text">
                {{ optional($attendance)->checkout_time ? $attendance->checkout_time->format('H:i') : '—' }}
            </span><br>
        </div>

        <form id="attendance-form" method="POST" action="{{ route('manager.attendance.action') }}">
            @csrf

            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
            <input type="hidden" name="photo_data" id="photo_data">

            <div class="d-flex flex-column align-items-center mb-3 position-relative">
                <video id="camera" autoplay playsinline></video>
                <canvas id="canvas" class="d-none"></canvas>

                <div id="processing-overlay">
                    <div class="spinner-border text-light mb-2"></div>
                    Processing… please wait
                </div>
            </div>

            <button type="button"
                id="checkin-btn"
                class="btn {{ $isCheckedIn ? 'btn-indigo' : 'btn-green' }} w-100">
                {{ $isCheckedIn ? 'Check-Out' : 'Check-In (Present)' }}
            </button>
        </form>
    </div>

    {{-- =============================
         MAIN DASHBOARD SECTIONS
       ============================= --}}
    <div class="row g-4">
        <div class="col-md-3 col-6">
            <div class="metric-card text-center">
                <h6 class="text-muted">Team Members</h6>
                <h2 class="fw-bold text-primary">{{ $teamCount }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="metric-card text-center">
                <h6 class="text-muted">Present Today</h6>
                <h2 class="fw-bold text-success">{{ $presentCount }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="metric-card text-center">
                <h6 class="text-muted">Absent Today</h6>
                <h2 class="fw-bold text-danger">{{ $absentCount }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="metric-card text-center">
                <h6 class="text-muted">On Leave</h6>
                <h2 class="fw-bold text-warning">{{ count($teamLeaves) }}</h2>
            </div>
        </div>
    </div>

    <hr class="my-5">

    {{-- Attendance Overview --}}
    <div class="styled-card mb-4">
        <div class="card-header bg-white border-0">
            <h5 class="fw-bold mb-0">Today's Attendance Overview</h5>
        </div>
        <div class="card-body">
            @if($todayAttendance->count())
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($todayAttendance as $att)
                            <tr>
                                <td>{{ $att->user->name }}</td>
                                <td>
                                    @if($att->status == 'present')
                                        <span class="badge bg-success">Present</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $att->check_in ?? '—' }}</td>
                                <td>{{ $att->check_out ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted text-center py-3">No attendance recorded today.</p>
            @endif
        </div>
    </div>

    {{-- Absent Members --}}
    <div class="styled-card mb-4">
        <div class="card-header bg-white border-0">
            <h5 class="fw-bold mb-0">Absent Members</h5>
        </div>
        <div class="card-body">
            @if($absentList->count())
                <ul class="list-group">
                    @foreach($absentList as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $user->name }}
                            <span class="badge bg-danger">Absent</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted text-center py-3">Everyone is accounted for today.</p>
            @endif
        </div>
    </div>

    {{-- Leaves --}}
    <div class="styled-card">
        <div class="card-header bg-white border-0">
            <h5 class="fw-bold mb-0">Employees on Leave</h5>
        </div>
        <div class="card-body">
            @if(count($teamLeaves))
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Leave Type</th>
                            <th>From</th>
                            <th>To</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teamLeaves as $leave)
                            <tr>
                                <td>{{ $leave->user->name }}</td>
                                <td>{{ ucfirst($leave->leave_type) }}</td>
                                <td>{{ $leave->from_date }}</td>
                                <td>{{ $leave->to_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted text-center py-3">No leave entries for today.</p>
            @endif
        </div>
    </div>

</div>

{{-- =============================
     Attendance Capture JavaScript
   ============================= --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const video = document.getElementById('camera');
    const canvas = document.getElementById('canvas');
    const photoInput = document.getElementById('photo_data');
    const lat = document.getElementById('latitude');
    const lng = document.getElementById('longitude');
    const btn = document.getElementById('checkin-btn');
    const form = document.getElementById('attendance-form');
    const flash = document.getElementById('flash-message');
    const overlay = document.getElementById('processing-overlay');

    // Camera start
    navigator.mediaDevices.getUserMedia({ video:{width:320, height:240} })
        .then(s => video.srcObject = s);

    btn.onclick = ()=>{
        const ctx = canvas.getContext('2d');
        canvas.width = 320; canvas.height = 240;
        ctx.drawImage(video,0,0);
        photoInput.value = canvas.toDataURL('image/jpeg', 0.3);

        navigator.geolocation.getCurrentPosition(pos=>{
            lat.value = pos.coords.latitude;
            lng.value = pos.coords.longitude;

            overlay.style.display='flex';

            fetch(form.action, {
                method:'POST',
                headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json'},
                body:new FormData(form)
            })
            .then(r=>r.json())
            .then(res=>{
                overlay.style.display='none';

                flash.innerHTML =
                `<div class="alert ${res.success ? 'alert-success':'alert-danger'} mt-3">
                    ${res.success || res.error}
                </div>`;
            });
        });
    };
});
</script>
@endsection
