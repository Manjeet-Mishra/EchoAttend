<x-app-layout>
  <style>
    body { margin: 0; font-family: "Segoe UI", Tahoma, sans-serif; background: #f9fafb; }
    .layout { display: flex; min-height: 100vh; }
    aside { width: 250px; background: linear-gradient(to bottom, #111827, #374151); color: #fff; box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2); }
    aside .logo { height: 70px; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #374151; font-size: 1.5rem; font-weight: bold; }
    aside nav a { display: block; padding: 12px 20px; color: #e5e7eb; text-decoration: none; transition: all 0.3s ease; }
    aside nav a:hover { transform: translateX(5px); background: linear-gradient(90deg, #4f46e5, #6366f1); color: #fff; }
    header { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 15px 25px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    header h2 { margin: 0; font-size: 1.25rem; font-weight: 600; }
    main { flex: 1; padding: 25px; }
    .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-bottom: 30px; }
    .btn { padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem; transition: all 0.3s ease; margin-right: 10px; }
    .btn.blue { background: #2563eb; color: #fff; }
    .btn.blue:hover { background: #1d4ed8; }
    .btn.green { background: #16a34a; color: #fff; }
    .btn.green:hover { background: #15803d; }
    .form-group { margin-bottom: 10px; }
    label { display: block; margin-bottom: 4px; font-weight: 600; color: #374151; }
    select, input { width: 100%; padding: 8px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.9rem; }
  </style>

  <div class="layout">
    <!-- Sidebar -->
    <aside>
      <div class="logo">LOGO</div>
      <nav>
          <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
          <a href="{{ route('admin.employees') }}">👥 Employees</a>
          <a href="{{ route('admin.reports.index') }}">📊 Reports</a>
          <a href="{{ route('admin.freezeList') }}">🧊 Frozen List</a>
          <a href="#">⚙️ Admin</a>
          <a href="#">🛠 Support</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <div style="flex:1; display:flex; flex-direction:column;">
      <!-- Header -->
      <header>
        <h2>📊 Reports</h2>
        <div class="top-buttons">
          <button onclick="window.location='{{ route('admin.notifications') }}'">🔔</button>
          <button onclick="window.location='{{ route('admin.profile') }}'">👤</button>
        </div>
      </header>

      <!-- Main Body -->
      <main>
        <!-- Flash -->
        @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="flash error">{{ session('error') }}</div>
        @endif

        <!-- Div 1: Attendance Report -->
        <div class="card">
          <h3 style="margin-bottom:12px;">🗓 Attendance Report</h3>

          <form id="attendanceForm" method="GET" action="{{ route('admin.reports.attendance.download') }}">
            <div class="form-group">
              <label>Select Duration:</label>
              <select name="duration" id="attendanceDuration" required>
                <option value="">-- Select Duration --</option>
                <option value="same_month">Same Month</option>
                <option value="previous_month">Previous Month</option>
                <option value="last_2_months">Last 2 Months</option>
                <option value="last_3_months">Last 3 Months</option>
                <option value="all">From Beginning</option>
              </select>
            </div>
            <button type="submit" class="btn blue">⬇️ Download</button>
            <button type="button" class="btn green" id="viewAttendanceBtn">👁 View</button>
          </form>
        </div>

        <!-- Div 2: Check-In/Out Report -->
        <div class="card">
          <h3 style="margin-bottom:12px;">⏰ Check-In / Check-Out Report</h3>

          <form id="checkinForm" method="GET" action="{{ route('admin.reports.checkinout.download') }}">
            <div class="form-group">
              <label>Select Duration:</label>
              <select name="duration" id="checkinDuration" required>
                <option value="">-- Select Duration --</option>
                <option value="same_month">Same Month</option>
                <option value="previous_month">Previous Month</option>
                <option value="last_2_months">Last 2 Months</option>
                <option value="last_3_months">Last 3 Months</option>
                <option value="all">From Beginning</option>
              </select>
            </div>
            <div class="form-group">
              <label>Enter Office Timing (e.g. 09:00:00)</label>
              <input type="time" name="office_time" required>
            </div>
            <button type="submit" class="btn blue">⬇️ Download</button>
            <button type="button" class="btn green" id="viewCheckinBtn">👁 View</button>
          </form>
        </div>
      </main>
    </div>
  </div>

  <script>
    // Attendance View
    document.getElementById('viewAttendanceBtn').addEventListener('click', function() {
      let duration = document.getElementById('attendanceDuration').value;
      if (!duration) { alert('⚠️ Please select a duration first.'); return; }
      window.location.href = '{{ route("admin.reports.attendance.view") }}?duration=' + duration;
    });

    // CheckIn/Out View
    document.getElementById('viewCheckinBtn').addEventListener('click', function() {
      let duration = document.getElementById('checkinDuration').value;
      if (!duration) { alert('⚠️ Please select a duration first.'); return; }
      let officeTime = document.querySelector('input[name="office_time"]').value;
      window.location.href = '{{ route("admin.reports.checkinout.view") }}?duration=' + duration + '&office_time=' + officeTime;
    });
  </script>
</x-app-layout>
