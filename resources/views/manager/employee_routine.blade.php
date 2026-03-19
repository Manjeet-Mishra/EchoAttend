@extends('layouts.app')

@section('content')

<style>

/* ========================== */
/*   GLOBAL UNIQUE THEME      */
/* ========================== */

:root {
    --primary: #2563eb;
    --primary-dark: #1e40af;
    --secondary: #10b981;
    --bg-soft: #f8fafc;
    --glass: rgba(255,255,255,0.7);
}

/* BACK BUTTON */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #eef2ff;
    border-radius: 40px;
    color: #3730a3;
    font-weight: 600;
    border: 1px solid #c7d2fe;
    transition: .25s;
    font-size: 15px;
}
.back-btn:hover {
    background: #c7d2fe;
    transform: translateX(-3px);
    box-shadow: 0px 4px 10px rgba(99,102,241,0.3);
}

/* HEADING */
.page-title {
    font-size: 28px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -1px;
    background: linear-gradient(to right, #2563eb, #10b981);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 24px;
}

@media(max-width: 480px) {
    .page-title {
        font-size: 22px;
        text-align: center;
    }
}

/* FILTER BOX */
.filter-box {
    background: var(--glass);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    padding: 16px;
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
}

/* INPUTS */
.filter-box input,
.filter-box select {
    border: 1px solid #d1d5db;
    padding: 10px 12px;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
    width: 100%;
}
.filter-box input:focus,
.filter-box select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 6px rgba(37,99,235,0.35);
}

/* FILTER GRID MOBILE */
@media(max-width: 640px) {
    .filter-box form {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
    }

    .filter-box button,
    .filter-box .btn-reset {
        grid-column: span 2;
    }
}

/* BUTTONS */
.btn-main {
    background: var(--primary);
    color: white;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 600;
    transition: .2s;
}
.btn-main:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(37,99,235,.35);
}

.btn-reset {
    background: #f3f4f6;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 600;
}
.btn-reset:hover {
    background: #e5e7eb;
}

/* TABLE BOX */
.table-container {
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    padding: 18px;
    overflow-x: auto;
}

/* TABLE BASE */
table {
    width: 100%;
    min-width: 900px; /* important for mobile scrolling */
    font-size: 14px;
}

/* TABLE HEADER */
.table-header {
    background: linear-gradient(to right, #d1fae5, #a7f3d0);
    color: #065f46;
    text-transform: uppercase;
    font-size: 12px;
}

/* ROWS */
table tr {
    transition: 0.2s;
}
table tr:hover {
    background: #f9fafb;
}

/* STATUS BADGE */
.status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}
.status-completed { background: #d1fae5; color: #065f46; }
.status-pending   { background: #fef3c7; color: #92400e; }
.status-cancelled { background: #fee2e2; color: #b91c1c; }

/* LOCATION BADGE */
.loc-badge {
    background: #e0e7ff;
    color: #3730a3;
    padding: 4px 10px;
    font-size: 11px;
    border-radius: 50px;
    white-space: nowrap;
    display: inline-block;
}

/* IMAGES */
.thumb-img {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    cursor: pointer;
    object-fit: cover;
}

@media(max-width: 480px) {
    .thumb-img {
        width: 38px;
        height: 38px;
    }
}

/* IMAGE MODAL */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999;
}
.modal-img {
    max-width: 92vw;
    max-height: 92vh;
    border-radius: 14px;
}
.modal-close {
    position: absolute;
    top: 20px;
    right: 30px;
    background: white;
    border-radius: 50%;
    padding: 5px 12px;
    font-size: 22px;
    cursor: pointer;
    font-weight: bold;
}

</style>



<div class="container mx-auto px-4 py-6">

    <!-- BACK BUTTON -->
    <a href="{{ route('manager.site-data') }}" class="back-btn mb-4">
        <span style="font-size: 18px;">←</span> Back
    </a>

    <!-- PREMIUM HEADING -->
    <h2 class="page-title">
        {{ $employee->name }} — Visit History
    </h2>

    {{-- FILTERS --}}
    <div class="filter-box mb-6">
        <form method="GET" action="{{ route('manager.routine.show', $employee->id) }}"
      class="flex flex-col sm:flex-row sm:flex-wrap gap-4">



            <input type="text" 
                   name="q" 
                   placeholder="Search by Site / Complaint" 
                   value="{{ request('q') }}"
                   class="w-full sm:w-56">

            <select name="filter" class="w-full sm:w-40">
                <option value="">Filter by</option>
                <option value="today" {{ request('filter')=='today' ? 'selected' : '' }}>Today</option>
                <option value="yesterday" {{ request('filter')=='yesterday' ? 'selected' : '' }}>Yesterday</option>
                <option value="this_month" {{ request('filter')=='this_month' ? 'selected' : '' }}>This Month</option>
                <option value="last_month" {{ request('filter')=='last_month' ? 'selected' : '' }}>Last Month</option>
            </select>

            <input type="date" name="from" value="{{ request('from') }}" class="w-full sm:w-auto">
            <input type="date" name="to" value="{{ request('to') }}" class="w-full sm:w-auto">

            <button class="btn-main">Apply</button>

            <a href="{{ url()->current() }}" class="btn-reset">Reset</a>



        </form>
    </div>


    {{-- TABLE --}}
    <div class="table-container">
        <table class="min-w-full table-auto text-sm">
            <thead class="table-header">
                <tr>
                    <th class="px-3 py-2">#</th>
                    <th class="px-3 py-2">Site</th>
                    <th class="px-3 py-2">Complaint</th>
                    <th class="px-3 py-2">Date</th>
                    <th class="px-3 py-2">In</th>
                    <th class="px-3 py-2">Out</th>
                    <th class="px-3 py-2">In Location</th>
                    <th class="px-3 py-2">Out Location</th>
                    <th class="px-3 py-2">In Image</th>
                    <th class="px-3 py-2">Out Image</th>
                    <th class="px-3 py-2">Document</th>
                    <th class="px-3 py-2">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($visits as $index => $visit)
                <tr class="border-b">
                    <td class="px-3 py-2">{{ $index + 1 }}</td>
                    <td class="px-3 py-2">{{ $visit->site_name ?? '—' }}</td>
                    <td class="px-3 py-2">{{ $visit->complain_number ?? '—' }}</td>
                    <td class="px-3 py-2">{{ $visit->visit_date }}</td>
                    <td class="px-3 py-2">{{ $visit->in_time ?? '—' }}</td>
                    <td class="px-3 py-2">{{ $visit->out_time ?? '—' }}</td>

                    <!-- IN LOCATION -->
                    <td class="px-3 py-2">
                        @if($visit->location_in)
                            <a target="_blank"
                               href="https://maps.google.com/?q={{ urlencode($visit->location_in) }}"
                               class="loc-badge">
                                📍 {{ Str::limit($visit->location_in, 10) }}
                            </a>
                        @else
                            —
                        @endif
                    </td>

                    <!-- OUT LOCATION -->
                    <td class="px-3 py-2">
                        @if($visit->location_out)
                            <a target="_blank"
                               href="https://maps.google.com/?q={{ urlencode($visit->location_out) }}"
                               class="loc-badge">
                                📍 {{ Str::limit($visit->location_out, 10) }}
                            </a>
                        @else
                            —
                        @endif
                    </td>

                    <!-- IN IMAGE -->
<td class="px-3 py-2 text-center">
    @if($visit->in_image)
        <img src="{{ asset('storage/' . $visit->in_image) }}"
             class="thumb-img"
             onclick="openImageModal('{{ asset('storage/' . $visit->in_image) }}')">
    @else
        —
    @endif
</td>

<!-- OUT IMAGE -->
<td class="px-3 py-2 text-center">
    @if($visit->out_image)
        <img src="{{ asset('storage/' . $visit->out_image) }}"
             class="thumb-img"
             onclick="openImageModal('{{ asset('storage/' . $visit->out_image) }}')">
    @else
        —
    @endif
</td>

<!-- DOCUMENT IMAGE -->
<td class="px-3 py-2 text-center">
    @if($visit->doc_img)
        <img src="{{ asset('storage/' . $visit->doc_img) }}"
             class="thumb-img"
             onclick="openImageModal('{{ asset('storage/' . $visit->doc_img) }}')">
    @else
        —
    @endif
</td>


                    <!-- STATUS -->
                    <td class="px-3 py-2">
                        <span class="status-badge 
                            {{ $visit->status == 'completed' ? 'status-completed' : '' }}
                            {{ $visit->status == 'pending' ? 'status-pending' : '' }}
                            {{ $visit->status == 'cancelled' ? 'status-cancelled' : '' }}">
                            {{ $visit->status }}
                        </span>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="12" class="text-center py-4 text-gray-500">No visits found.</td>
                </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="mt-5">
        {{ $visits->appends(request()->query())->links() }}
    </div>

</div>



{{-- IMAGE MODAL --}}
<div id="imageModal" class="modal-overlay">
    <img id="modalImage" class="modal-img">
    <div class="modal-close" onclick="closeImageModal()">✕</div>
</div>

<script>
function openImageModal(src) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageModal').style.display = 'flex';
}

function closeImageModal() {
    document.getElementById('imageModal').style.display = 'none';
}
</script>

@endsection
