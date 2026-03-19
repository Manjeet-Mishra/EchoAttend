<x-app-layout>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f9fafb;
    }
    .layout { display: flex; min-height: 100vh; }
    aside {
      width: 250px;
      background: linear-gradient(to bottom, #111827, #374151);
      color: #fff;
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
    aside nav a:hover {
      transform: translateX(5px);
      background: linear-gradient(90deg, #4f46e5, #6366f1);
      color: #fff;
    }
    header {
      display: flex; justify-content: space-between; align-items: center;
      background: #fff; padding: 15px 25px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    header h2 { margin: 0; font-size: 1.25rem; font-weight: 600; }
    main { flex: 1; padding: 25px; }
    .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 10px; border: 1px solid #e5e7eb; text-align: left; }
    th { background: #f3f4f6; }
    .btn { padding: 6px 12px; border-radius: 5px; border: none; cursor: pointer; }
    .btn.back { background: #6366f1; color: #fff; }
    .btn.back:hover { background: #4f46e5; }
  </style>

  <div class="layout">
    <!-- Sidebar -->
    <aside>
      <div class="logo">LOGO</div>
      <nav>
        <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('admin.employees') }}">👥 Employees</a>
        <a href="{{ route('admin.reports') }}" style="background:#4f46e5;">📊 Reports</a>
        <a href="#">⚙️ Admin</a>
        <a href="#">🛠 Support</a>
      </nav>
    </aside>

    <!-- Main Content -->
    <div style="flex:1; display:flex; flex-direction:column;">
      <!-- Header -->
      <header>
        <h2>⏰ Check-In / Check-Out Report</h2>
        <div class="top-buttons">
          <button onclick="window.location='{{ route('admin.notifications') }}'">🔔</button>
          <button onclick="window.location='{{ route('admin.profile') }}'">👤</button>
        </div>
      </header>

      <!-- Main Body -->
      <main>
        <div class="card">
          <button class="btn back" onclick="window.location='{{ route('admin.reports') }}'">⬅️ Back to Reports</button>
          
          @if($data->isEmpty())
            <p style="margin-top: 20px;">No records found for the selected duration.</p>
          @else
            <table>
              <thead>
                <tr>
                  <th>Employee Name</th>
                  <th>Email</th>
                  <th>Date</th>
                  <th>Check-In Time</th>
                  <th>Check-Out Time</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($data as $item)
                  <tr>
                    <td>{{ $item->user->name ?? 'NA' }}</td>
                    <td>{{ $item->user->email ?? 'NA' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->date)->format('Y-m-d') }}</td>
                    <td>{{ $item->checkin_time ? \Carbon\Carbon::parse($item->checkin_time)->format('H:i') : 'NA' }}</td>
                    <td>{{ $item->checkout_time ? \Carbon\Carbon::parse($item->checkout_time)->format('H:i') : 'NA' }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @endif
        </div>
      </main>
    </div>
  </div>
</x-app-layout>
