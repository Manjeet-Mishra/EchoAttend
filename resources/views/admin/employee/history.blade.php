<x-app-layout>
    <style>
    body {
        background: #f3f4f6;
    }

    .history-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
        text-align: center;
    }

    .filter-box {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 25px;
    }

    .filter-box input {
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
    }

    .filter-box button {
        padding: 10px 18px;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        background: linear-gradient(90deg,#4f46e5,#6366f1);
        color: white;
        transition: .3s;
    }

    .filter-box button:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(79,70,229,0.4);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        border-radius: 12px;
        overflow: hidden;
    }

    thead {
        background: linear-gradient(90deg,#1e293b,#334155);
        color: white;
    }

    th, td {
        padding: 12px 14px;
        text-align: center;
    }

    th {
        font-weight: 600;
        font-size: 13px;
        letter-spacing: .5px;
    }

    tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: 0.2s;
    }

    tbody tr:hover {
        background: #f1f5f9;
    }

    .thumb {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 8px;
        cursor: pointer;
        border: 2px solid #e5e7eb;
        transition: .3s;
    }

    .thumb:hover {
        transform: scale(1.1);
        border-color: #6366f1;
    }

    .location-link {
        color: #4f46e5;
        font-weight: 500;
        text-decoration: none;
    }

    .location-link:hover {
        text-decoration: underline;
    }

    .muted {
        color: #94a3b8;
        font-size: 13px;
    }

    .small {
        font-size: 12px;
    }

    .status-present {
        color: #16a34a;
        font-weight: 600;
    }

    .status-absent {
        color: #dc2626;
        font-weight: 600;
    }

    .pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
    }
</style>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-center">
            📊 Attendance History
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6">

        {{-- Month Filter --}}
        <form method="GET" class="mb-4">
            <input type="month" name="month" value="{{ request('month') }}"
                   class="border px-3 py-2 rounded">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">
                View
            </button>
        </form>

        @include('admin.employee.partials.attendance_table', [
            'attendances' => $attendances
        ])

    </div>
</x-app-layout>