<x-app>


<style>
  body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f9fafb;
  }

  html {
      scroll-behavior: smooth;
  }
  
  

  .layout {
      display: flex;
      min-height: 100vh;
  }

  aside {
      width: 250px;
      background: linear-gradient(to bottom, #111827, #374151);
      color: #fff;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
      transition: width 0.3s ease;
  }
  aside .logo {
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid #374151;
      font-size: 1.5rem;
      font-weight: bold;
  }
  aside nav a {
      display: block;
      padding: 12px 20px;
      color: #e5e7eb;
      text-decoration: none;
      transition: all 0.3s ease;
  }
  aside nav a:hover {
      transform: translateX(5px);
      background: linear-gradient(90deg, #4f46e5, #6366f1);
      color: #fff;
  }

  header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 15px 25px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  }
  header h2 {
      margin: 0;
      font-size: 1.25rem;
      font-weight: 600;
  }
  header .top-buttons button {
      background: #e5e7eb;
      border: none;
      padding: 8px 12px;
      border-radius: 50%;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 1.2rem;
  }
  header .top-buttons button:hover {
      background: #d1d5db;
      box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
      transform: scale(1.1);
  }

  main {
      flex: 1;
      padding: 25px;
  }

  .flash {
      margin-bottom: 15px;
      padding: 12px;
      border-radius: 6px;
      animation: fadeSlide 0.6s ease forwards;
  }
  .flash.success { background: #d1fae5; color: #065f46; }
  .flash.error { background: #fee2e2; color: #991b1b; }
  @keyframes fadeSlide {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
  }

  .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
  }
  .card {
      background: #fff;
      padding: 20px;
      text-align: center;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
  }
  .card.clickable {
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .card.clickable:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
  }
  .card h3 { margin: 0; color: #6b7280; font-size: 0.9rem; }
  .card p { margin: 10px 0 0; font-size: 1.5rem; font-weight: bold; }

  table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
      font-size: 0.95rem;
  }
  table th, table td {
      border: 1px solid #e5e7eb;
      padding: 10px;
      text-align: center;
      vertical-align: middle;
  }
  table thead {
      background: #f3f4f6;
      position: sticky;
      top: 0;
      z-index: 1;
  }
  table tbody tr:hover {
      background: #f9fafb;
      transform: translateX(2px);
      transition: all 0.3s ease;
  }

  .btn {
      padding: 6px 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.9rem;
      transition: all 0.3s ease;
  }
  .btn.green { background: #16a34a; color: #fff; }
  .btn.green:hover { background: #15803d; box-shadow: 0 0 10px rgba(22,163,74,0.5); }
  .btn.red { background: #dc2626; color: #fff; }
  .btn.red:hover { background: #b91c1c; box-shadow: 0 0 10px rgba(220,38,38,0.5); }
  .btn.blue { background: #2563eb; color: #fff; }
  .btn.blue:hover { background: #1d4ed8; box-shadow: 0 0 10px rgba(37,99,235,0.5); }

  .approve-select {
      padding: 6px 8px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      font-size: 0.9rem;
      background: #fff;
      appearance: none;
      -webkit-appearance: none;
  }

  @media (max-width: 768px) {
      aside { width: 60px; }
      aside nav a { text-align: center; padding: 12px 0; }
      aside .logo { font-size: 1rem; }
      header h2 { font-size: 1rem; }
      table th, table td { font-size: 0.85rem; padding: 8px; }
  }

  /* Optional: search input style */
  .table-search { margin-bottom: 10px; padding: 6px; width: 100%; border: 1px solid #d1d5db; border-radius: 6px; }
</style>

<div class="layout" style="margin-top: 64px;">
  <aside>
      <div class="logo">LOGO</div>
      <nav>
          <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
          <a href="{{ route('admin.employees') }}">👥 Employees</a>
          <a href="{{ route('admin.reports.index') }}">📊 Reports</a>
          <a href="{{ route('admin.freezeList') }}">🧊 Frozen List</a>
          <a href="{{ route('admin.employeeRoutine') }}">📅 Employee Routine</a>

          <a href="{{ route('admin.settings') }}">⚙️ Admin</a>

          <a href="#">🛠 Support</a>
      </nav>
  </aside>

  <div style="flex:1; display:flex; flex-direction:column;">
      <header>
          <h2>Admin Dashboard</h2>
          <div class="top-buttons">
              <button onclick="window.location='{{ route('admin.notifications') }}'">🔔</button>
              <button onclick="window.location='{{ route('admin.profile') }}'">👤</button>
              <button onclick="window.location='{{ route('admin.manage') }}'">🧰</button>
              <button onclick="window.location='{{ route('admin.managers') }}'">👥</button>
              
          </div>
      </header>

      <main>
          @if(session('success'))
          <div class="flash success">{{ session('success') }}</div>
          @endif
          @if(session('error'))
          <div class="flash error">{{ session('error') }}</div>
          @endif

          <div class="cards">
              <div class="card"><h3>Total Employees</h3><p style="color:#2563eb;">{{ $totalEmployees ?? 0 }}</p></div>
              <div class="card"><h3>Pending Approvals</h3><p style="color:#ca8a04;">{{ $pending->count() }}</p></div>
              <div class="card clickable" onclick="scrollToSection('todayAttendance')">
                  <h3>Present Today</h3>
                  <p style="color:#16a34a;">{{ $today->where('status','present')->count() }}</p>
              </div>
              <div class="card clickable" onclick="scrollToSection('remainingAttendance')">
                  
    <h3>Absent Today</h3>
    <p style="color:#dc2626;">{{ $absentToday ?? 0 }}</p>
</div>
          </div>
          

          <!-- Pending Employees -->
<div class="card" style="text-align:left;">
    <h3 style="margin-bottom:12px;">Pending Employees</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company Code</th>
                <th style="min-width:300px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pending as $p)
<tr>
    <td>{{ $p->name }}</td>
    <td>{{ $p->email }}</td>
    <td>{{ $p->company_code ?? '-' }}</td>
    <td>
        <form method="POST" action="{{ route('admin.approve', $p->id) }}" style="display:inline-flex; gap:8px; align-items:center;">
            @csrf
            @method('PATCH')

            <select name="role" class="approve-select">
                <option value="employee" {{ ($p->role ?? 'employee') === 'employee' ? 'selected' : '' }}>Employee</option>
                <option value="admin" {{ ($p->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>

            @if(auth()->user()->admin_level === 'head' && (($p->role ?? '') === 'admin' || old('role') === 'admin'))
            <select name="admin_level" class="approve-select">
                <option value="">Normal Admin</option>
                <option value="level1" {{ ($p->admin_level ?? '') === 'level1' ? 'selected' : '' }}>Level 1 Admin</option>
            </select>
            @endif

            <button type="submit" class="btn green">✅ Approve</button>
        </form>

        <!-- Employee reject -->
        <form method="POST" action="{{ route('admin.reject', $p->id) }}" style="display:inline; margin-left:8px;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn red" onclick="return confirm('Are you sure you want to reject this employee?')">❌ Reject</button>
        </form>
    </td>
</tr>
@empty
<tr><td colspan="4" style="color:#6b7280;">No pending employees.</td></tr>
@endforelse

        </tbody>
    </table>
</div>

@if(auth()->user()->admin_level === 'head')
<div class="card" style="text-align:left; margin-top:20px;">
    <h3 style="margin-bottom:12px;">Manage Admins</h3>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Current Role</th>
                <th>Admin Level</th>
                <th style="min-width:250px;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $a)
            <tr>
                <td>{{ $a->name }}</td>
                <td>{{ $a->email }}</td>
                <td>{{ ucfirst($a->role) }}</td>
                <td>{{ $a->admin_level ?? 'Normal' }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.updateRole', $a->id) }}" style="display:inline-flex; gap:8px; align-items:center;">
                        @csrf
                        @method('PATCH')

                        <select name="role" class="approve-select">
                            <option value="employee" {{ $a->role === 'employee' ? 'selected' : '' }}>Employee</option>
                            <option value="admin" {{ $a->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>

                        <select name="admin_level" class="approve-select">
                            <option value="">Normal Admin</option>
                            <option value="level1" {{ $a->admin_level === 'level1' ? 'selected' : '' }}>Level 1 Admin</option>
                        </select>

                        <button type="submit" class="btn green">Update</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="color:#6b7280;">No admins found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endif



          <!-- Pending Leave Requests -->
          <div class="card" style="text-align:left; margin-top:20px;">
              <h3 style="margin-bottom:12px;">Pending Leave Requests</h3>
              <table>
                  <thead>
                      <tr>
                          <th>Employee Name</th>
                          <th>From</th>
                          <th>To</th>
                          <th>Reason</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                      @forelse($pendingLeaves as $leave)
                      <tr>
                          <td>{{ $leave->user->name }}</td>
                          <td>{{ \Carbon\Carbon::parse($leave->from_date)->format('d/m/Y') }}</td>
                          <td>{{ \Carbon\Carbon::parse($leave->to_date)->format('d/m/Y') }}</td>
                          <td>{{ $leave->reason }}</td>
                          <td>
                              <form method="POST" action="{{ route('admin.leave.approve', $leave->id) }}" style="display:inline-flex; gap:8px;">
                                  @csrf
                                  @method('PATCH')
                                  <button type="submit" class="btn green">✅ Approve</button>
                              </form>
                              <form method="POST" action="{{ route('admin.leave.reject', $leave->id) }}" 
      style="display:inline; margin-left:8px;">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn red" 
            onclick="return confirm('Are you sure you want to reject this leave request?')">
        ❌ Reject
    </button>
</form>

                          </td>
                      </tr>
                      @empty
                      <tr><td colspan="5" style="color:#6b7280;">No pending leave requests.</td></tr>
                      @endforelse
                  </tbody>
              </table>
          </div>

          <!-- Today Attendance -->
          <div id="todayAttendance" class="card" style="text-align:left;">
              <h3 style="margin-bottom:12px;">Today’s Attendance</h3>
              <input type="text" placeholder="Search employee..." class="table-search" id="attendanceSearch">
              <table id="todaysAttendanceTable">
                  <thead>
                      <tr><th>Employee</th><th>Status</th><th>Check-in</th><th>Check-out</th></tr>
                  </thead>
                  <tbody>
                      @forelse($today as $a)
                      <tr>
                          <td>{{ $a->user->name }}</td>
                          <td>{{ $a->status ?? '-' }}</td>
                          <td>{{ $a->checkin_time ?? '-' }}</td>
                          <td>{{ $a->checkout_time ?? '-' }}</td>
                      </tr>
                      @empty
                      <tr><td colspan="4" style="color:#6b7280;">No attendance records today.</td></tr>
                      @endforelse
                  </tbody>
              </table>
          </div>

          <!-- Remaining Attendance -->
          <div id="remainingAttendance" class="card" style="text-align:left; margin-top:20px;">
              <h3 style="margin-bottom:12px;">Remaining Attendance</h3>
              <table>
                  <thead>
                      <tr><th>Employee</th><th>Email</th><th>Company Code</th></tr>
                  </thead>
                  <tbody>
                      @forelse($remainingAttendance as $emp)
                      <tr>
                          <td>{{ $emp->name }}</td>
                          <td>{{ $emp->email }}</td>
                          <td>{{ $emp->company_code ?? '-' }}</td>
                      </tr>
                      @empty
                      <tr><td colspan="3" style="color:#6b7280;">All employees have marked attendance today.</td></tr>
                      @endforelse
                  </tbody>
              </table>
          </div>

          <!-- Today’s Leave -->
          <div id="todayLeave" class="card" style="text-align:left; margin-top:20px;">
              <h3 style="margin-bottom:12px;">Today’s Leave</h3>
              <table>
                  <thead>
                      <tr><th>Employee</th><th>From</th><th>To</th><th>Reason</th></tr>
                  </thead>
                  <tbody>
                      @forelse($todaysLeaves ?? [] as $leave)
                      <tr>
                          <td>{{ $leave->user->name }}</td>
                          <td>{{ \Carbon\Carbon::parse($leave->from_date)->format('d/m/Y') }}</td>
                          <td>{{ \Carbon\Carbon::parse($leave->to_date)->format('d/m/Y') }}</td>
                          <td>{{ $leave->reason }}</td>
                      </tr>
                      @empty
                      <tr><td colspan="4" style="color:#6b7280;">No employees on leave today.</td></tr>
                      @endforelse
                  </tbody>
              </table>
          </div>

          <!-- My Attendance -->
          <div class="card" style="background:#f9fafb; text-align:left;">
              <h3 style="margin-bottom:12px;">My Attendance</h3>
              @include('admin.employee.attendance')
          </div>

      </main>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Smooth scroll to sections
    window.scrollToSection = function(id) {
        const el = document.getElementById(id);
        if(el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    // Flash message auto-hide
    setTimeout(() => {
        document.querySelectorAll('.flash').forEach(flash => {
            flash.style.transition = 'opacity 0.5s';
            flash.style.opacity = 0;
            setTimeout(() => flash.remove(), 500);
        });
    }, 3500);

    // Attendance search filter
    const searchInput = document.getElementById('attendanceSearch');
    const tableRows = document.querySelectorAll('#todaysAttendanceTable tbody tr');

    searchInput?.addEventListener('input', function(){
        const filter = this.value.toLowerCase();
        tableRows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
});
</script>

</x-app>

















