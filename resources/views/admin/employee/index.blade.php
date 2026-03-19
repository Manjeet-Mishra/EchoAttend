<x-app-layout>
  <style>
    body { font-family: 'Poppins', sans-serif; background: #0f172a; color: #e2e8f0; margin:0; padding:0; }
    .container { max-width:1100px; margin:30px auto; padding:20px; background:#1e293b; border-radius:14px; box-shadow:0 4px 16px rgba(0,0,0,0.25); }
    .header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:20px; }
    .header h2 { font-size:24px; font-weight:700; color:#38bdf8; }
    .search-bar { display:flex; align-items:center; gap:8px; background:#0f172a; border:1px solid #334155; border-radius:8px; padding:6px 10px; }
    .search-bar input { background:transparent; border:none; outline:none; color:#e2e8f0; width:220px; }
    .search-bar button { background:#3b82f6; color:#fff; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; font-size:14px; transition:0.3s; }
    .search-bar button:hover { background:#2563eb; }
    .alert { background:#065f46; color:#d1fae5; padding:10px 14px; border-radius:8px; margin-bottom:15px; }
  </style>

  <div class="container">
    <div class="header">
      <h2>👥 Employee Management</h2>

      <form id="searchForm" method="GET" action="{{ route('admin.employees') }}" class="search-bar">
        <input type="text" name="search" id="searchInput" placeholder="Search employee..." value="{{ request('search') }}">
        <button type="submit">Apply</button>
      </form>
    </div>

    @if(session('success'))
      <div class="alert">{{ session('success') }}</div>
    @endif

    <div id="employeeTable" style="background-color: rgba(255, 255, 255); border-radius: 12px; padding : 5px;">
      @include('admin.employee.partials.table', ['employees' => $employees])
      @include('admin.employee.partials.pagination', ['employees' => $employees])
    </div>
  </div>

  <script>
    const searchInput = document.getElementById('searchInput');
    const employeeTable = document.getElementById('employeeTable');
    let typingTimer;

    searchInput.addEventListener('keyup', function() {
      clearTimeout(typingTimer);
      typingTimer = setTimeout(() => {
        const query = this.value;
        fetch(`{{ route('admin.employees') }}?search=${encodeURIComponent(query)}`, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
          employeeTable.innerHTML = data.html + data.pagination;
        });
      }, 400);
    });

    document.addEventListener('click', function(e) {
      if (e.target.matches('.pagination a')) {
        e.preventDefault();
        const url = e.target.getAttribute('href');
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
          .then(res => res.json())
          .then(data => {
            employeeTable.innerHTML = data.html + data.pagination;
          });
      }
    });
  </script>
</x-app-layout>
