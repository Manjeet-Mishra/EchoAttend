<x-app-layout>
<style>
    body {
        font-family: "Segoe UI", Tahoma, sans-serif;
        background: #f9fafb;
        color: #111827;
    }
    .container {
        padding: 25px;
        max-width: 1000px;
        margin: 0 auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.4s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #111827;
    }

    .flash {
        margin-bottom: 15px;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: 500;
        animation: fadeSlide 0.5s ease;
    }
    .flash.success {
        background: #d1fae5;
        color: #065f46;
    }
    .flash.error {
        background: #fee2e2;
        color: #991b1b;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 15px;
    }
    thead {
        background: #f3f4f6;
        color: #111827;
    }
    th, td {
        border: 1px solid #e5e7eb;
        padding: 10px;
        text-align: center;
    }
    tr:hover {
        background: #f9fafb;
        transition: 0.3s ease;
    }

    .btn {
        display: inline-block;
        padding: 6px 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .btn.green {
        background: #16a34a;
        color: #fff;
    }
    .btn.green:hover {
        background: #15803d;
        box-shadow: 0 0 10px rgba(22,163,74,0.4);
    }
    .btn.gray {
        background: #e5e7eb;
        color: #111827;
    }
    .btn.gray:hover {
        background: #d1d5db;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>

<div class="container">
    <div class="top-bar">
        <h2>🧊 Frozen Employees</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn gray">⬅ Back</a>
    </div>

    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company Code</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($frozenEmployees as $emp)
                <tr>
                    <td>{{ $emp->name }}</td>
                    <td>{{ $emp->email }}</td>
                    <td>{{ $emp->company_code }}</td>
                    <td>
                        <form action="{{ route('admin.unfreeze', $emp->id) }}" method="POST" onsubmit="return confirm('Unfreeze this employee?');">
                            @csrf
                            <button type="submit" class="btn green">Unfreeze</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="color:#6b7280; padding:15px;">No frozen employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</x-app-layout>
