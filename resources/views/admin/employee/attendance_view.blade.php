<x-app-layout>
@push('styles')
<style>
/* ---------- Base Layout ---------- */
body {
  background: radial-gradient(circle at top, #1e3a8a, #111827);
  font-family: 'Inter', sans-serif;
  color: #fff;
  margin: 0;
}

.page-wrap {
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px;
}

/* ---------- Card ---------- */
.card {
  background: rgba(255,255,255,0.08);
  border-radius: 16px;
  padding: 22px;
  box-shadow: 0 8px 30px rgba(0,0,0,0.35);
  backdrop-filter: blur(12px);
  transition: all 0.35s ease;
  border: 1px solid rgba(255,255,255,0.15);
}
.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 40px rgba(0,0,0,0.45);
}

/* ---------- Top Row ---------- */
.top-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 14px;
  margin-bottom: 18px;
}

/* ---------- Filters ---------- */
.filters {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 10px;
}

select, input[type="date"], input[type="text"] {
  background: rgba(255,255,255,0.1);
  border: 1px solid rgba(255,255,255,0.25);
  color: #fff;
  padding: 9px 14px;
  border-radius: 10px;
  outline: none;
  font-size: 14px;
  transition: all 0.25s ease;
}
select:hover, input:hover {
  background: rgba(255,255,255,0.15);
}
select:focus, input:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 2px rgba(59,130,246,0.3);
}

/* ---------- Buttons ---------- */
button.btn, a.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #2563eb, #1d4ed8);
  color: #fff;
  border: none;
  padding: 9px 16px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 500;
  letter-spacing: 0.3px;
  transition: all 0.25s ease;
  text-decoration: none;
}
button.btn:hover, a.btn:hover {
  background: linear-gradient(135deg, #1d4ed8, #1e40af);
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(37,99,235,0.4);
}

button.btn.secondary, a.btn.secondary {
  background: linear-gradient(135deg, #6b7280, #4b5563);
}
button.btn.secondary:hover, a.btn.secondary:hover {
  background: linear-gradient(135deg, #4b5563, #374151);
}

/* ---------- Table ---------- */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 16px;
  font-size: 14px;
  border-radius: 10px;
  overflow: hidden;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(10px);
  transition: all 0.3s ease;
}
thead th {
  background: rgba(255,255,255,0.12);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 12px 10px;
  color: #e5e7eb;
  font-weight: 600;
}
tbody tr {
  transition: all 0.3s ease;
}
tbody tr:hover {
  background: rgba(255,255,255,0.1);
  transform: scale(1.01);
}
th, td {
  padding: 12px 10px;
  color: #fff;
  border-bottom: 1px solid rgba(255,255,255,0.05);
}

/* ---------- Misc ---------- */
.small, .muted {
  font-size: 13px;
  color: rgba(255,255,255,0.7);
}
.location-link {
  color: #60a5fa;
  text-decoration: underline;
  transition: color 0.25s;
}
.location-link:hover {
  color: #3b82f6;
}
.center { text-align: center; }

/* ---------- Responsive ---------- */
@media (max-width: 768px) {
  .filters {
    flex-direction: column;
    align-items: stretch;
  }
  select, input, button {
    width: 100%;
  }
  table {
    font-size: 13px;
  }
}

/* ---------- Thumbnail Images ---------- */
.thumb {
  width: 50px;
  height: 50px;
  object-fit: cover;
  border-radius: 8px;
  border: 1px solid rgba(255, 255, 255, 0.25);
  transition: transform 0.25s ease, box-shadow 0.25s ease;
  margin: 2px;
}
.thumb:hover {
  transform: scale(1.08);
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
}

/* ---------- Responsive Images ---------- */
@media (max-width: 1024px) {
  .thumb {
    width: 44px;
    height: 44px;
  }
}
/* ---------- Styled Select Dropdown ---------- */
select {
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  padding: 9px 14px;
  border-radius: 10px;
  border: 1px solid rgba(255,255,255,0.25);
  appearance: none; /* removes default arrow style */
  -webkit-appearance: none;
  -moz-appearance: none;
  outline: none;
  cursor: pointer;
  font-size: 14px;
  transition: all 0.25s ease;
}

/* Arrow icon for select */
select::-ms-expand { display: none; } /* remove arrow in IE/Edge */

/* Focus & Hover */
select:hover, select:focus {
  background: rgba(255,255,255,0.15);
  border-color: #3b82f6;
  box-shadow: 0 0 0 2px rgba(59,130,246,0.3);
  color: #fff;
}

/* Option text color */
option {
  background: #111827; /* dark background for dropdown options */
  color: #fff;          /* white text */
}

</style>
@endpush

@php
    $user = Auth::user();
    $isAdmin = $user->role === 'admin';
@endphp

<div class="page-wrap animate__animated animate__fadeIn">
    <h1 class="text-3xl font-semibold mb-5 tracking-wide" style="color:#f9fafb;">Attendance History</h1>

    <div class="card">
        <div class="top-row">
            <div class="filters">
                <form id="filterForm" method="GET"
                    action="{{ $isAdmin ? route('admin.employee.attendance.history') : route('employee.attendance.history') }}"
                    style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">

                    <select name="filter" id="filterSelect">
                        <option value="today" {{ $filter==='today'?'selected':'' }}>Today</option>
                        <option value="yesterday" {{ $filter==='yesterday'?'selected':'' }}>Yesterday</option>
                        <option value="last10" {{ $filter==='last10'?'selected':'' }}>Last 10 Days</option>
                        <option value="last_month" {{ $filter==='last_month'?'selected':'' }}>Last Month</option>
                        <option value="last2" {{ $filter==='last2'?'selected':'' }}>Last 2 Months</option>
                        <option value="last3" {{ $filter==='last3'?'selected':'' }}>Last 3 Months</option>
                        <option value="other" {{ $filter==='other'?'selected':'' }}>Custom</option>
                    </select>

                    <div id="customRange" style="display:{{ $filter==='other'?'flex':'none' }}; gap:8px;">
                        <input type="date" name="start_date" value="{{ $start_date ?? '' }}">
                        <input type="date" name="end_date" value="{{ $end_date ?? '' }}">
                    </div>

                    @if($isAdmin)
                        <input type="text" name="q" id="searchInput" placeholder="Search name/email" value="{{ request('q') }}" style="min-width:160px;">
                    @endif

                    <button type="submit" class="btn">Apply</button>
                    <a href="{{ $isAdmin ? route('admin.employee.attendance.history') : route('employee.attendance.history') }}" 
                       class="btn secondary">Reset</a>
                </form>
            </div>

            <div>
                @if($isAdmin)
                    <a href="{{ route('dashboard') }}" class="muted" style="text-decoration:none;">← Back to Dashboard</a>
                @else
                    <a href="{{ route('employee.attendance') }}" class="muted" style="text-decoration:none;">← Back to My Attendance</a>
                @endif
            </div>
        </div>

        <div id="attendanceTable">
    @include('admin.employee.partials.attendance_table', ['attendances' => $attendances])
</div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const filterSelect = document.getElementById('filterSelect');
    const customRange = document.getElementById('customRange');
    const searchInput = document.getElementById('searchInput');
    const attendanceTable = document.getElementById('attendanceTable');

    filterSelect.addEventListener('change', () => {
        customRange.style.display = filterSelect.value === 'other' ? 'flex' : 'none';
    });

    const fetchTable = (page = 1) => {
        const formData = new FormData(filterForm);
        formData.append('page', page);
        const params = new URLSearchParams(formData).toString();
        const url = filterForm.action + '?' + params;

        fetch(url, { headers: { 'X-Requested-With':'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(res => res.text())
            .then(html => attendanceTable.innerHTML = html)
            .catch(console.error);
    };

    filterForm.addEventListener('submit', e => {
        e.preventDefault();
        fetchTable();
    });

    if(searchInput){
        let searchTimeout;
        searchInput.addEventListener('keyup', function(){
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(fetchTable, 500);
        });
    }

    customRange.querySelectorAll('input').forEach(input => input.addEventListener('change', fetchTable));

    document.addEventListener('click', function(e){
        const link = e.target.closest('.pagination a');
        if(link){
            e.preventDefault();
            const page = new URL(link.href).searchParams.get('page') || 1;
            fetchTable(page);
        }
    });
});
</script>
@endpush
</x-app-layout>
