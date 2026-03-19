<x-app-layout>
<style>
  body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, sans-serif;
      background: #f9fafb;
  }

  .layout {
      display: flex;
      min-height: 100vh;
  }

  aside {
      width: 250px;
      background: linear-gradient(to bottom, #111827, #374151);
      color: #fff;
      box-shadow: 2px 0 8px rgba(0,0,0,0.2);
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
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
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
      font-size: 1.2rem;
      transition: all 0.3s ease;
  }
  header .top-buttons button:hover {
      background: #d1d5db;
      transform: scale(1.1);
  }

  main {
      flex: 1;
      padding: 25px;
  }

  /* Navigation inside manage page */
  .sub-nav {
      display: flex;
      gap: 20px;
      margin-bottom: 25px;
  }
  .sub-nav a {
      text-decoration: none;
      color: #374151;
      font-weight: 500;
      padding: 6px 12px;
      border-radius: 6px;
      transition: all 0.3s ease;
  }
  .sub-nav a:hover {
      background: #4f46e5;
      color: #fff;
  }

  /* Manage cards */
  .cards {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: space-between;
  }
  .card {
      flex: 0 0 calc(50% - 10px); /* 2 per row with gap */
      background: #fff;
      padding: 25px;
      text-align: center;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      cursor: pointer;
      transition: all 0.3s ease;
      min-height: 120px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      font-size: 1.1rem;
      font-weight: 500;
  }
  .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      background: #f3f4f6;
  }

  @media (max-width: 768px) {
      aside { width: 60px; }
      aside nav a { padding: 12px 0; text-align: center; }
      header h2 { font-size: 1rem; }
      .card { flex: 0 0 100%; }
  }
</style>

<div class="layout">
  <!-- Aside menu -->
  <aside>
      <div class="logo">LOGO</div>
      <nav>
          <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
          <a href="{{ route('admin.employee.attendance.history') }}">📊 Attendance History</a>
          <a href="#">📝 Apply Leave</a>
          <a href="{{ route('employee.leave.history') }}">📋 Leave History</a>
          <a href="{{ route('admin.manage') }}">🧰 Manage</a>
      </nav>
  </aside>

  <!-- Main content -->
  <div style="flex:1; display:flex; flex-direction:column;">
      <header>
          <h2>Manage Dashboard</h2>
          <div class="top-buttons">
              <button onclick="window.location='{{ route('admin.notifications') }}'">🔔</button>
              <button onclick="window.location='{{ route('admin.profile') }}'">👤</button>
              <button onclick="window.location='{{ route('admin.manage') }}'">🧰</button>
          </div>
      </header>

      <main>
          <!-- Sub navigation -->
          <div class="sub-nav">
              <a href="{{ route('admin.dashboard') }}">Dashboard</a>
              <a href="{{ route('admin.employee.attendance.history') }}">Attendance History</a>
              <a href="#">Apply Leave</a>
              <a href="{{ route('employee.leave.history') }}">Leave History</a>
          </div>

          <!-- Manage cards -->
          <div class="cards">
              <div class="card" onclick="window.location='{{ route('admin.calmanage') }}'">Edit Calendar</div>
              <div class="card" onclick="window.location='{{ route('admin.leave.manage') }}'">Leave Control</div>

              <div class="card">Empty</div>
              <div class="card">Empty</div>
          </div>

      </main>
  </div>
</div>
</x-app-layout>
