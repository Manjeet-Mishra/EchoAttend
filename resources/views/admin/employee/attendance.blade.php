<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-2xl text-gray-800 tracking-wide text-center">
      📌 Attendance
    </h2>
    <p class="text-center text-gray-500 mt-1 text-sm">
      Simple • Secure • Smart Attendance
    </p>
  </x-slot>

  @php
    $summary = $summary ?? [
      'month' => now()->format('Y-m'),
      'totalDays' => 0,
      'workingDays' => 0,
      'present' => 0,
      'absent' => 0,
      'leave' => 0,
    ];

    $isCheckedIn = $attendance && $attendance->status === 'present' && is_null($attendance->checkout_time);
    $role = Auth::user()->role;
  @endphp

  <style>
    .card{
      background:#fff;
      border-radius:16px;
      padding:1.4rem;
      box-shadow:0 8px 20px rgba(0,0,0,.06);
      margin-bottom:1.6rem;
    }
    

    .btn{
      padding:.75rem 1.5rem;
      border-radius:12px;
      font-weight:600;
      border:none;
      cursor:pointer;
      transition:.3s;
      display:inline-flex;
      align-items:center;
      gap:8px;
    }
    
    #processing-overlay{
  pointer-events: none;
}
#processing-overlay.flex{
  pointer-events: auto;
}

    .btn:hover{transform:translateY(-2px)}
    .btn-green{background:linear-gradient(90deg,#16a34a,#22c55e);color:#fff}
    .btn-indigo{background:linear-gradient(90deg,#4f46e5,#6366f1);color:#fff}
    .btn-red{background:linear-gradient(90deg,#dc2626,#ef4444);color:#fff}

    .summary-card{
      background:linear-gradient(135deg,#f8fafc,#eef2ff);
      border-radius:16px;
      padding:1.2rem;
      text-align:center;
    }
    .summary-card h3{font-size:1.7rem;font-weight:700}

    video{
      border-radius:16px;
      border:3px solid #e0e7ff;
      max-width:340px;
      width:100%;
    }

    #processing-overlay{
      display:none;
      position:absolute;
      inset:0;
      background:rgba(0,0,0,.6);
      z-index:20;
      align-items:center;
      justify-content:center;
      flex-direction:column;
      color:#fff;
      border-radius:16px;
    }
    .spinner{
      border:6px solid #e5e7eb;
      border-top:6px solid #6366f1;
      border-radius:50%;
      width:42px;height:42px;
      animation:spin 1s linear infinite;
      margin-bottom:10px;
    }
    @keyframes spin{to{transform:rotate(360deg)}}
  </style>

  <div class="max-w-5xl mx-auto p-4 sm:p-6" style="margin-top:100px;">

    {{-- ===================== 🔝 ACTION AREA ===================== --}}
    <div class="card text-center bg-gradient-to-br from-indigo-50 to-blue-50 py-10 px-6">

      <h3 class="text-xl font-semibold text-gray-700 mb-1">
        📸 Attendance Action
      </h3>
      <p class="text-sm text-gray-500 mb-4">
        Camera & location required for secure attendance
      </p>

      {{-- TODAY STATUS --}}
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6 text-sm">
        <div><strong>Date</strong><br>{{ now()->toDateString() }}</div>
        <div><strong>Status</strong><br>{{ optional($attendance)->status ?? '—' }}</div>
        <div><strong>Check-In</strong><br>{{ optional($attendance)->checkin_time?->format('H:i') ?? '—' }}</div>
        <div><strong>Check-Out</strong><br>{{ optional($attendance)->checkout_time?->format('H:i') ?? '—' }}</div>
      </div>

      {{-- CAMERA --}}
      <form id="attendance-form" method="POST"
        action="{{ $role==='admin' ? route('admin.employee.attendance.action') : route('employee.attendance.action') }}">
        @csrf

        @if($role==='admin')
          <input type="hidden" name="employee_id" value="{{ request('employee_id') }}">
        @endif

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">
        <input type="hidden" name="photo_data" id="photo_data">

        <div class="relative flex justify-center mb-5">
          <video id="camera" autoplay playsinline></video>
          <canvas id="canvas" class="hidden"></canvas>

          <div id="processing-overlay" class="flex">
            <div class="spinner"></div>
            Processing…
          </div>
        </div>

        <button type="button" id="checkin-btn"
          class="btn {{ $isCheckedIn ? 'btn-indigo' : 'btn-green' }}">
          {{ $isCheckedIn ? '🚪 Check-Out & End Day' : '🟢 Start Day (Check-In)' }}
        </button>
      </form>

      @if(!$isCheckedIn && empty(optional($attendance)->status))
        <form method="POST" action="{{ route('employee.absent') }}" class="mt-4">
          @csrf
          <button class="btn btn-red">❌ Mark Absent</button>
        </form>
      @endif
    </div>

    {{-- ===================== 📊 HISTORY / SUMMARY ===================== --}}
    <div class="card">

      {{-- MONTH FILTER --}}
      <form method="GET" class="flex justify-center mb-6 gap-3">
        <input type="month" name="month" value="{{ $summary['month'] }}"
          class="border rounded-xl px-4 py-2">
        <button class="btn btn-indigo">🔍 View</button>
      </form>

      {{-- SUMMARY --}}
      <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="summary-card">
          <p>Total Days</p>
          <h3>{{ $summary['totalDays'] }}</h3>
        </div>
        <div class="summary-card">
          <p>Working</p>
          <h3 class="text-indigo-600">{{ $summary['workingDays'] }}</h3>
        </div>
        <div class="summary-card">
          <p>Present</p>
          <h3 class="text-green-600">{{ $summary['present'] }}</h3>
        </div>
        <div class="summary-card">
          <p>Absent</p>
          <h3 class="text-red-600">{{ $summary['absent'] }}</h3>
        </div>
        <div class="summary-card">
          <p>Leave</p>
          <h3 class="text-yellow-600">{{ $summary['leave'] }}</h3>
        </div>
      </div>

    </div>
  </div>

<script>
document.addEventListener("DOMContentLoaded", () => {

  const video = document.getElementById('camera');
  const canvas = document.getElementById('canvas');
  const photo = document.getElementById('photo_data');
  const lat = document.getElementById('latitude');
  const lng = document.getElementById('longitude');
  const btn = document.getElementById('checkin-btn');
  const form = document.getElementById('attendance-form');
  const overlay = document.getElementById('processing-overlay');

  /* ================= CAMERA ================= */
  navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => video.srcObject = stream)
    .catch(() => alert('Camera permission required'));

  /* ================= LOCATION FUNCTION ================= */
  function getLocation(retry = 0) {
    navigator.geolocation.getCurrentPosition(
      position => {
        lat.value = position.coords.latitude;
        lng.value = position.coords.longitude;
        captureAndSubmit();
      },
      error => {
        if (retry < 2) {
          // Retry for unstable GPS
          setTimeout(() => getLocation(retry + 1), 1500);
        } else {
          handleLocationError(error);
          overlay.style.display = 'none';
        }
      },
      {
        enableHighAccuracy: true,
        timeout: 15000,
        maximumAge: 0
      }
    );
  }

  /* ================= ERROR HANDLING ================= */
  function handleLocationError(error) {
    switch (error.code) {
      case error.PERMISSION_DENIED:
        alert("Location permission denied. Please allow location access from browser settings.");
        break;
      case error.POSITION_UNAVAILABLE:
        alert("Location unavailable. Please move to open area and retry.");
        break;
      case error.TIMEOUT:
        alert("Location request timed out. Please try again.");
        break;
      default:
        alert("Unable to fetch location.");
    }
  }

  /* ================= CAPTURE + SUBMIT ================= */
  function captureAndSubmit() {
    canvas.width = 320;
    canvas.height = 240;
    canvas.getContext('2d').drawImage(video, 0, 0, 320, 240);
    photo.value = canvas.toDataURL('image/jpeg', 0.4);

    fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      },
      credentials: 'same-origin'
    })
    .then(() => location.reload())
    .catch(() => {
      overlay.style.display = 'none';
      alert('Attendance submission failed. Please retry.');
    });
  }

  /* ================= BUTTON ACTION ================= */
  btn.onclick = () => {
    overlay.style.display = 'flex';

    navigator.permissions.query({ name: 'geolocation' }).then(result => {
      if (result.state === 'denied') {
        overlay.style.display = 'none';
        alert("Location permission is blocked. Please enable it from browser settings.");
      } else {
        getLocation();
      }
    });
  };

});
</script>

</x-app-layout>
