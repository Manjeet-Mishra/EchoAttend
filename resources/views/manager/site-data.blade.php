{{-- resources/views/manager/site-data.blade.php --}}
<x-app-layout>

<style>

/* ------------------------------------------------------ */
/* GLOBAL THEME COLORS                                     */
/* ------------------------------------------------------ */
:root {
    --primary: #2563eb;
    --primary-dark: #1e40af;
    --light: #f3f4f6;
    --border: #e5e7eb;
    --bg-soft: #f9fafb;
}

/* ------------------------------------------------------ */
/* BACK BUTTON                                             */
/* ------------------------------------------------------ */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--light);
    border-radius: 45px;
    color: #1f2937;
    font-size: 15px;
    font-weight: 600;
    border: 1px solid var(--border);
    transition: .25s;
}
.back-btn:hover {
    background: #e5e7eb;
    transform: translateX(-3px);
    box-shadow: 0px 3px 8px rgba(0,0,0,0.08);
}

/* ------------------------------------------------------ */
/* PAGE TITLE                                              */
/* ------------------------------------------------------ */
.page-title {
    font-size: 28px;
    font-weight: 800;
    background: linear-gradient(to right, #2563eb, #10b981);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 20px;
}

@media(max-width: 480px) {
    .page-title {
        font-size: 22px;
        text-align: center;
    }
}

/* ------------------------------------------------------ */
/* CARD WRAPPER                                            */
/* ------------------------------------------------------ */
.card {
    background: #fff;
    border-radius: 18px;
    padding: 20px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    overflow-x: auto;
}

/* ------------------------------------------------------ */
/* TABLE                                                   */
/* ------------------------------------------------------ */
table {
    width: 100%;
    min-width: 720px;
    font-size: 14px;
    border-collapse: collapse;
}

.table-header {
    background: linear-gradient(to right, #a7f3d0, #6ee7b7);
    color: #064e3b;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: .6px;
}

th, td {
    padding: 12px 16px;
    border-bottom: 1px solid var(--light);
}

tr:hover {
    background: #f9fafb;
}

/* ------------------------------------------------------ */
/* BUTTON                                                  */
/* ------------------------------------------------------ */
.btn-primary {
    background: var(--primary);
    color: white;
    padding: 8px 14px;
    border-radius: 10px;
    font-weight: 600;
    transition: .25s;
}
.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0px 4px 10px rgba(37,99,235,.3);
}

@media(max-width: 480px) {
    .btn-primary {
        padding: 7px 12px;
        font-size: 13px;
    }
}

/* ------------------------------------------------------ */
/* MODAL                                                   */
/* ------------------------------------------------------ */
.custom-modal {
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(4px);
}

.modal-box {
    background: white;
    border-radius: 18px;
    width: 92%;
    max-width: 850px;
    max-height: 82vh;
    overflow-y: auto;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    animation: fadeIn .25s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-12px); }
    to   { opacity: 1; transform: translateY(0); }
}

.modal-header {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    font-weight: 600;
    font-size: 18px;
}

.close-btn {
    font-size: 26px;
    cursor: pointer;
    color: #6b7280;
    transition: .2s;
}
.close-btn:hover {
    color: #111827;
    transform: scale(1.1);
}

/* ------------------------------------------------------ */
/* MOBILE SPACING FIX                                      */
/* ------------------------------------------------------ */
@media(max-width: 640px) {
    th, td {
        padding: 10px 12px;
        font-size: 13px;
    }

    .card {
        padding: 14px;
        border-radius: 14px;
    }
}

</style>

<div class="container mx-auto px-4 py-6">

    <!-- Updated Back Button -->
    <a href="{{ url()->previous() }}" class="back-btn mb-4">
        <span style="font-size: 18px;">←</span> Back
    </a>

    <!-- Updated Gradient Title -->
    <h2 class="page-title">
        🏗️ Team Site Visits
    </h2>

    <div class="overflow-x-auto card">
        <table class="min-w-full text-sm sm:text-base">
            <thead class="table-header">
                <tr>
                    <th>#</th>
                    <th>Employee</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($employees as $index => $employee)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="font-semibold text-blue-700">{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->phone ?? '—' }}</td>
                        <td class="text-center">
                            <button 
                                onclick="showRoutine({{ $employee->id }}, '{{ $employee->name }}')"
                                class="btn-primary">
                                View Routine
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">No employees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


<!-- Routine Modal -->
<div id="routineModal" 
     class="fixed inset-0 custom-modal hidden z-50 flex justify-center items-start pt-20">

    <div class="modal-box">
        <div class="modal-header flex justify-between items-center">
            <h3 id="employeeName">Employee Routine</h3>
            <span onclick="closeRoutine()" class="close-btn">&times;</span>
        </div>

        <div id="routineContent" class="p-5">
            Loading...
        </div>
    </div>
</div>

<script>
function showRoutine(employeeId, name) {
    const modal = document.getElementById('routineModal');
    const content = document.getElementById('routineContent');
    const header = document.getElementById('employeeName');

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    header.textContent = name + " — Visit History";
    content.innerHTML = 'Loading...';

    fetch(`/manager/employee-routine/${employeeId}`)
        .then(res => res.text())
        .then(html => content.innerHTML = html)
        .catch(() => content.innerHTML = "<p class='text-red-500'>Error loading data</p>");
}

function closeRoutine() {
    document.getElementById('routineModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
</script>

</x-app-layout>
