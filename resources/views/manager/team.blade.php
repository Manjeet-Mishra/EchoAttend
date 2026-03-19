<x-app-layout>

<style>
    /* ===== Page Layout ===== */
    body {
        background: linear-gradient(to bottom right, #f6f8fc, #ffffff);
        font-family: 'Inter', sans-serif;
    }

    h2 {
        animation: fadeInDown 0.6s ease;
    }

    /* ===== Card Styling ===== */
    .card {
        background: #fff;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        margin-bottom: 30px;
        transition: transform .3s ease, box-shadow .3s ease;
        animation: fadeInUp 0.5s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.10);
    }

    /* ===== Stats Grid ===== */
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 20px;
    }

    .stats .item {
        background: #ffffff;
        padding: 20px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        transition: 0.3s ease;
        animation: fadeInUp 0.7s ease;
        position: relative;
        overflow: hidden;
    }

    .stats .item:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.10);
    }

    .stats .item::before {
        content: "";
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 5px;
        background: linear-gradient(to right, #6366f1, #3b82f6);
    }

    .stats .item h3 {
        margin: 0;
        font-size: 0.95rem;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stats .item p {
        margin-top: 10px;
        font-size: 1.5rem;
        font-weight: bold;
        color: #1e293b;
    }

    /* ===== Table Styling ===== */
    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        margin-top: 20px;
    }

    th {
        background: #eef2ff;
        padding: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        color: #333;
        text-transform: uppercase;
    }

    td {
        padding: 14px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        transition: .3s ease;
        font-size: 0.95rem;
    }

    tbody tr {
        transition: .3s ease;
    }

    tbody tr:hover td {
        background: #f3f4ff;
        transform: scale(1.01);
        box-shadow: 0 4px 18px rgba(0,0,0,0.12);
    }

    /* ===== Status Pills ===== */
    .pill {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .present { background: #dcfce7; color: #166534; }
    .absent { background: #fee2e2; color: #b91c1c; }
    .leave { background: #dbeafe; color: #1e40af; }

    /* ===== Animations ===== */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>


<div class="max-w-6xl mx-auto p-4">
    <h2 class="text-2xl font-bold mb-6" style="color: white; font-weight: 900; font-size: 20px">👥 My Team Overview</h2>

    <!-- Summary Metrics -->
    <div class="stats">
        <div class="item"><h3>Total Members</h3><p>{{ $totalMembers }}</p></div>
        <div class="item"><h3>Present Today</h3><p style="color:#16a34a;">{{ $presentToday }}</p></div>
        <div class="item"><h3>Absent Today</h3><p style="color:#dc2626;">{{ $absentToday }}</p></div>
        <div class="item"><h3>On Leave</h3><p style="color:#2563eb;">{{ $leaveToday }}</p></div>
    </div>
    
    <br>

    <!-- Team Table -->
    <div class="card">
        <h3 class="text-xl font-semibold mb-4">Team Directory</h3>

        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status Today</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                </tr>
            </thead>

            <tbody>
            @foreach($team as $member)
                @php $data = $attendanceData[$member->id] ?? null; @endphp
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone ?? '—' }}</td>

                    <td>
                        @if($data)
                            @if($data->status == 'present')
                                <span class="pill present">Present</span>
                            @elseif($data->status == 'absent')
                                <span class="pill absent">Absent</span>
                            @else
                                <span class="pill leave">Leave</span>
                            @endif
                        @else
                            —
                        @endif
                    </td>

                    <td>{{ $data?->checkin_time ? $data->checkin_time->format('H:i') : '—' }}</td>
                    <td>{{ $data?->checkout_time ? $data->checkout_time->format('H:i') : '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

</x-app-layout>
