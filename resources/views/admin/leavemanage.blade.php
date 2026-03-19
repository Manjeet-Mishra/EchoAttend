<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">🗓️ Manage Annual Leave per Employee</h2>
    </x-slot>

    {{-- INTERNAL CSS --}}
    <style>
        body {
            background: #0f172a; /* dark navy */
        }

        .container-box {
            background: #1e293b;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 0 20px rgba(0,0,0,0.35);
            margin-top: 25px;
            color: #e2e8f0;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #f8fafc;
        }

        .alert-success {
            background: #064e3b;
            color: #a7f3d0;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .alert-error {
            background: #7f1d1d;
            color: #fecaca;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e293b;
        }

        thead {
            background: #334155;
        }

        th {
            padding: 10px;
            font-size: 14px;
            color: #93c5fd;
            text-align: left;
        }

        td {
            padding: 12px;
            font-size: 14px;
            color: #e2e8f0;
        }

        tr:nth-child(even) {
            background: #243044;
        }

        tr:hover {
            background: #3b4960;
            transition: 0.2s;
        }

        input[type=number] {
            background: #0f172a;
            border: 1px solid #475569;
            padding: 7px 10px;
            border-radius: 8px;
            width: 80px;
            color: #f1f5f9;
            outline: none;
        }

        input[type=number]:focus {
            border-color: #6366f1;
            box-shadow: 0 0 5px #6366f1;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: white;
        }

        .btn-primary:hover {
            background: #4f46e5;
        }

        .btn-secondary {
            background: #475569;
            color: #e2e8f0;
        }

        .btn-secondary:hover {
            background: #64748b;
        }

        .btn-danger {
            background: #7f1d1d;
            color: #fecaca;
        }

        .btn-danger:hover {
            background: #991b1b;
        }

        .top-tools {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .top-tools input {
            width: 100px;
        }

        .count-text {
            margin-left: auto;
            color: #94a3b8;
            font-size: 14px;
        }
    </style>

    <div class="max-w-6xl mx-auto container-box">

        {{-- SUCCESS / ERROR --}}
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <p style="font-size: 14px; color:#94a3b8; margin-bottom: 18px;">
            Assign annual leave quota for each employee. Manager approvals will be limited to these quotas.
        </p>

        <form method="POST" action="{{ route('admin.leave.updateMultiple') }}">
            @csrf

            <div class="top-tools">
                <label>Apply to all:</label>
                <input id="bulk_apply" type="number" min="0" max="365" placeholder="e.g. 12">
                <button type="button" class="btn btn-primary" id="applyToAllBtn">Apply</button>

                <div class="count-text">
                    Showing <strong>{{ $employees->count() }}</strong> employees
                </div>
            </div>

            <div style="overflow-x:auto; border:1px solid #334155; border-radius:10px; margin-top:14px;">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Email</th>
                            <th>Current Quota</th>
                            <th>Set Leave (days)</th>
                            <th>Remaining</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($employees as $index => $employee)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $employee->name }}</strong>
                                @if(!empty($employee->designation))
                                    <div style="font-size:12px; color:#94a3b8;">{{ $employee->designation }}</div>
                                @endif
                            </td>

                            <td>{{ $employee->email }}</td>

                            <td>{{ $employee->annual_leave ?? $organisation->default_annual_leave ?? '—' }}</td>

                            <td>
                                <input
                                    type="number"
                                    name="leaves[{{ $employee->id }}][annual]"
                                    value="{{ old('leaves.' . $employee->id . '.annual', $employee->annual_leave ?? $organisation->default_annual_leave ?? '') }}"
                                    min="0"
                                    max="365"
                                    required
                                >

                                @if($errors->has('leaves.' . $employee->id . '.annual'))
                                    <p style="font-size:12px;color:#fca5a5;">
                                        {{ $errors->first('leaves.' . $employee->id . '.annual') }}
                                    </p>
                                @endif
                            </td>

                            <td>{{ $employee->remaining_leave ?? 'N/A' }}</td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" style="text-align:center;color:#94a3b8; padding:20px;">
                                No employees found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="display:flex; gap:12px; margin-top:18px;">
                <button type="submit" class="btn btn-primary">💾 Save All</button>

                <a href="{{ url()->previous() }}" class="btn btn-secondary">← Back</a>

                <button type="button" id="resetBtn" class="btn btn-danger" style="margin-left:auto;">
                    Reset
                </button>
            </div>
        </form>
    </div>

    {{-- JS --}}
    <script>
        (function() {
            const applyBtn = document.getElementById('applyToAllBtn');
            const bulkInput = document.getElementById('bulk_apply');
            const resetBtn = document.getElementById('resetBtn');

            applyBtn?.addEventListener('click', () => {
                const val = bulkInput.value;
                if (val === '') {
                    alert('Please enter a value!');
                    return;
                }
                document.querySelectorAll('input[name^="leaves"]').forEach(el => el.value = val);
            });

            resetBtn?.addEventListener('click', () => {
                if (!confirm('Reset all values?')) return;
                window.location.reload();
            });
        })();
    </script>

</x-app-layout>
