<table style="width:100%; border-collapse:collapse; border-radius:10px; overflow:hidden;">
  <thead style="background:#334155;">
    <tr>
      <th style="padding:12px 14px; color:#93c5fd;">ID</th>
      <th style="padding:12px 14px; color:#93c5fd;">Name</th>
      <th style="padding:12px 14px; color:#93c5fd;">Email</th>
      <th style="padding:12px 14px; color:#93c5fd;">Current Role</th>
      <th style="padding:12px 14px; color:#93c5fd;">Change Role</th>
      <th style="padding:12px 14px; color:#93c5fd;">Action</th>
    </tr>
  </thead>
  <tbody>
    @forelse($employees as $emp)
      <tr style="border-bottom:1px solid #475569; {{ $emp->status === 'frozen' ? 'opacity:0.5; background:#1e293b;' : '' }}">
        <td style="padding:12px;">{{ $emp->id }}</td>
        <td style="padding:12px;">{{ $emp->name }}</td>
        <td style="padding:12px;">{{ $emp->email }}</td>
        <td style="padding:12px;">{{ ucfirst($emp->role) }}</td>
        <td style="padding:12px;">
          <form action="{{ route('admin.updateRole', $emp->id) }}" method="POST" style="display:flex; gap:8px;">

            @csrf
            @method('PATCH')
            <select name="role" style="background:#0f172a; border:1px solid #475569; color:white; border-radius:6px; padding:5px 8px;">
  <option value="employee" {{ $emp->role === 'employee' ? 'selected' : '' }}>Employee</option>
  <option value="manager" {{ $emp->role === 'manager' ? 'selected' : '' }}>Manager</option>
  <option value="admin" {{ $emp->role === 'admin' ? 'selected' : '' }}>Admin</option>
  <option value="accountant" {{ $emp->role === 'accountant' ? 'selected' : '' }}>Accountant</option>
</select>

            <button type="submit" style="background:#3b82f6; color:white; padding:5px 10px; border-radius:6px; border:none;">Save</button>
          </form>
        </td>
        <td style="padding:12px;">
          <!-- Edit Button (disabled for now) -->
          <button 
            style="background:#10b981; color:white; padding:5px 10px; border-radius:6px; border:none; cursor:pointer;"
            disabled
          >
            Edit
          </button>

          <!-- Delete (Freeze) Button -->
          <button 
            style="background:#ef4444; color:white; padding:5px 10px; border-radius:6px; border:none; cursor:pointer; margin-left:6px;"
            onclick="confirmFreeze('{{ $emp->id }}', '{{ $emp->name }}')"
            {{ $emp->status === 'frozen' ? 'disabled' : '' }}
          >
            Freeze
          </button>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="6" style="text-align:center; padding:15px; color:#9ca3af;">No employees found.</td>
      </tr>
    @endforelse
  </tbody>
</table>

<script>
function confirmFreeze(id, name) {
  if (confirm(`⚠️ Are you sure you want to terminate ${name} from the employee list?`)) {
    fetch(`/admin/freeze/${id}`, {
  method: 'POST',
  headers: {
    'X-CSRF-TOKEN': '{{ csrf_token() }}',
    'Content-Type': 'application/json',
  },
})
.then(response => response.json())
.then(data => {
  alert(data.message);
  location.reload();
})
.catch(error => console.error('Error:', error));

  }
}
</script>
