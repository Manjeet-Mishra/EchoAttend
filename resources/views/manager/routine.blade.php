@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">
        Employee Routine ({{ auth()->user()->company_code }})
    </h2>

    <div class="bg-white rounded-lg shadow-md p-4">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Employee Name</th>
                    <th class="px-4 py-2 text-left">Email</th>
                    <th class="px-4 py-2 text-left">Phone</th>
                    <th class="px-4 py-2 text-left">Today’s Status</th>
                    <th class="px-4 py-2 text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $index => $employee)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 font-medium text-blue-600 cursor-pointer"
                            onclick="showRoutine({{ $employee->id }}, '{{ $employee->name }}')">
                            {{ $employee->name }}
                        </td>
                        <td class="px-4 py-2">{{ $employee->email }}</td>
                        <td class="px-4 py-2">{{ $employee->phone ?? '—' }}</td>
                        <td class="px-4 py-2">
                            @if($employee->hasSiteVisitToday())
                                <span class="text-green-600 font-semibold">Visited</span>
                            @else
                                <span class="text-red-500">No Visit</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">
                            <button onclick="showRoutine({{ $employee->id }}, '{{ $employee->name }}')"
                                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 text-sm" style="color: red;">
                                View Routine
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-4">
                            No employees found for your company.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal --}}
{{-- ✅ inside your @section('content') --}}
<div id="routineModal"
     style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65);
            backdrop-filter:blur(3px); z-index:9999; overflow:auto; padding:20px;">

    <div style="background:#fff; border-radius:10px; max-width:95%; width:95%;
                margin:40px auto; box-shadow:0 6px 30px rgba(0,0,0,0.35);
                display:flex; flex-direction:column; max-height:90vh; position:relative;">

        <!-- Header -->
        <div style="padding:14px 20px; border-bottom:1px solid #e6e6e6;
                    display:flex; justify-content:space-between; align-items:center;
                    background:#fafafa; position:sticky; top:0; z-index:20;">
            <h3 id="employeeName" style="margin:0; font-size:18px; font-weight:600; color:#222;">
                Employee Routine
            </h3>
            <button onclick="closeRoutine()" style="border:none; background:none; font-size:20px; color:#666; cursor:pointer;">✖</button>
        </div>

        <!-- ✅ Scrollable content -->
        <div id="routineContent" style="padding:16px; flex:1; overflow:auto;">
            <div id="routineInner">Loading...</div>
        </div>

        <!-- Footer -->
        <div style="padding:10px 20px; border-top:1px solid #e6e6e6;
                    background:#fafafa; text-align:right;">
            <button onclick="closeRoutine()"
                    style="background:#2563eb; color:#fff; border:none;
                           padding:8px 14px; border-radius:6px; cursor:pointer;">
                Close
            </button>
        </div>
    </div>
</div>

<script>
function showRoutine(employeeId, name) {
    const modal = document.getElementById('routineModal');
    const inner = document.getElementById('routineInner');
    const nameHeader = document.getElementById('employeeName');

    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    nameHeader.textContent = name + " — Visit Details";
    inner.innerHTML = '<p style="color:#777;">Loading...</p>';

    fetch(`/manager/employee-routine/${employeeId}`)

        .then(res => res.text())
        .then(html => inner.innerHTML = html)
        .catch(() => inner.innerHTML = "<p style='color:red;'>Error loading data</p>");
}

function closeRoutine() {
    document.getElementById('routineModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}
</script>

@endsection
