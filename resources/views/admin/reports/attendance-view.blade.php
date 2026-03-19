<x-app-layout>
  <style>
    body { margin: 0; font-family: "Segoe UI", Tahoma, sans-serif; background: #f9fafb; }
    .layout { display: flex; min-height: 100vh; }
    aside {
      width: 250px; background: linear-gradient(to bottom, #111827, #374151); color: #fff;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
    }
    aside .logo {
      height: 70px; display: flex; align-items: center; justify-content: center;
      border-bottom: 1px solid #374151; font-size: 1.5rem; font-weight: bold;
    }
    aside nav a {
      display: block; padding: 12px 20px; color: #e5e7eb; text-decoration: none;
      transition: all 0.3s ease;
    }
    aside nav a:hover { transform: translateX(5px); background: linear-gradient(90deg, #4f46e5, #6366f1); color: #fff; }
    header { display: flex; justify-content: space-between; align-items: center; background: #fff;
      padding: 15px 25px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    header h2 { margin: 0; font-size: 1.25rem; font-weight: 600; }
    main { flex: 1; padding: 25px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #d1d5db; padding: 10px; text-align: left; }
    th { background: #f3f4f6; font-weight: 600; }
    tr:hover { background: #f9fafb; }
    .empty { padding: 15px; background: #f3f4f6; border: 1px dashed #d1d5db; border-radius: 6px; text-align: center; color: #6b7280; }
  </style>

  <div class="layout">
    <!-- Sidebar -->
    <aside>
      <div class="logo">LOGO</div>
      <nav>
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('admin.employees') }}">👥 Employees</a>
        <a href="{{ route('admin.reports') }}" style="background:#4f46e5;">📊 Reports</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <div style="flex:1; display:flex; flex-direction:column;">
      <!-- Header -->
      <header>
        <h2>🗓 Attendance Report</h2>
        <div>
          <button onclick="window.location='{{ route('admin.notifications') }}'">🔔</button>
          <button onclick="window.location='{{ route('admin.profile') }}'">👤</button>
        </div>
      </header>

      <!-- Main Body -->
      <main>
        @if($data->isEmpty())
          <div class="empty">No attendance records found.</div>
        @else
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Employee</th>
                <th>Date</th>
                <th>Status</th>
                <th>Check-In</th>
                <th>Check-Out</th>
              </tr>
            </thead>
            <tbody>
              @foreach($data as $index => $record)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $record->user->name ?? 'N/A' }}</td>
                  <td>{{ $record->date ?? '-' }}</td>
                  <td>{{ ucfirst($record->status ?? '-') }}</td>
                  <td>{{ $record->checkin_time ?? '-' }}</td>
                  <td>{{ $record->checkout_time ?? '-' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @endif
      </main>
    </div>
  </div>
</x-app-layout>
