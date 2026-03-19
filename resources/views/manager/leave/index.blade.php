<x-app-layout>
<style>
/* ===== Manager Dashboard CSS ===== */

.container-fluid{
    padding:100px 20px 0px 20px;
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
.card h3 { margin:0; color:#6b7280; font-size:0.9rem; }
.card p { margin:10px 0 0; font-size:1.5rem; font-weight:bold; }

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    font-size:0.95rem;
}
table th, table td {
    border:1px solid #e5e7eb;
    padding:10px;
    text-align:center;
    vertical-align:middle;
}
table thead {
    background:#f3f4f6;
    position: sticky;
    top:0;
    z-index:1;
}
table tbody tr:hover {
    background:#f9fafb;
    transform: translateX(2px);
    transition: all 0.3s ease;
}

.btn {
    padding:6px 14px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:0.9rem;
    transition: all 0.3s ease;
}
.btn.green { background:#16a34a; color:#fff; }
.btn.green:hover { background:#15803d; box-shadow:0 0 10px rgba(22,163,74,0.5); }
.btn.red { background:#dc2626; color:#fff; }
.btn.red:hover { background:#b91c1c; box-shadow:0 0 10px rgba(220,38,38,0.5); }

@media (max-width:768px){
    table th, table td { font-size:0.85rem; padding:8px; }
}
</style>

<div class="container-fluid mt-4">

    <h4 class="mb-4">📝 Team Leave Overview</h4>

    <!-- Summary Cards -->
    <div class="cards">
        <div class="card">
            <h3>Pending Leaves</h3>
            <p style="color:#ca8a04;">{{ $pendingLeaves->count() }}</p>
        </div>
        <div class="card">
            <h3>Approved Leaves</h3>
            <p style="color:#16a34a;">{{ $approvedCount }}</p>
        </div>
        <div class="card">
            <h3>Rejected Leaves</h3>
            <p style="color:#dc2626;">{{ $rejectedCount }}</p>
        </div>
    </div>

    <!-- Pending Leave Requests Table -->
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
                        <form action="{{ route('manager.leave.approve', $leave->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <button type="submit">Approve</button>
</form>
                        <form action="{{ route('manager.leave.reject', $leave->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <button type="submit">Reject</button>
</form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="color:#6b7280;">No pending leave requests.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</x-app-layout>