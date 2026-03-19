{{-- resources/views/admin/employee/leave_employee.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Application</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    /* === DARK MODERN THEME === */
    body {
        font-family: "Poppins", sans-serif;
        margin: 0;
        padding: 20px;
        background: #0f172a; /* dark navy */
        color: #e2e8f0;
    }

    .container {
        max-width: 850px;
        margin: auto;
        background: #1e293b;
        padding: 35px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.06);
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        font-size: 26px;
        font-weight: 600;
        color: #60a5fa;
        margin-bottom: 30px;
        text-shadow: 0 0 8px rgba(96,165,250,0.5);
    }

    /* LABELS */
    label {
        font-weight: 600;
        display: block;
        margin-top: 18px;
        color: #e2e8f0;
        letter-spacing: .3px;
    }

    /* INPUT + TEXTAREA */
    input, textarea {
        width: 100%;
        padding: 14px;
        margin-top: 8px;
        border-radius: 12px;
        border: 1px solid #334155;
        background: #0f172a;
        color: white;
        font-size: 15px;
        box-sizing: border-box;
        transition: 0.2s ease;
    }

    input:focus, textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 8px rgba(59, 130, 246, 0.6);
        outline: none;
    }

    input[readonly] {
        background: #1e293b;
        color: #94a3b8;
        border-color: #334155;
    }

    textarea {
        resize: vertical;
        min-height: 110px;
    }

    /* FLEX DATES ROW */
    .date-fields {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .date-fields div {
        flex: 1;
        min-width: 250px;
    }

    /* BUTTONS */
    .btn {
        width: 100%;
        padding: 15px;
        margin-top: 30px;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.25s;
    }

    .btn-submit {
        background: linear-gradient(135deg, #3b82f6, #6366f1);
        color: white;
        box-shadow: 0 0 12px rgba(59,130,246,0.5);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 18px rgba(99,102,241,0.7);
    }

    .btn-back {
        background: #475569;
        color: white;
    }

    .btn-back:hover {
        background: #334155;
    }

    /* RESPONSIVE */
    @media (max-width: 600px) {
        body { padding: 10px; }
        .container { padding: 22px; }
        h2 { font-size: 22px; }
    }
</style>
</head>

<body>

<div class="container">
    <h2>📝 Leave Application Form</h2>

    <form method="POST" action="{{ route('leave.store') }}">
        @csrf

        <!-- Company -->
        <label>Company Name</label>
        <input type="text" value="{{ $user->organisation->organisation_name ?? 'N/A' }}" readonly>

        <!-- Employee -->
        <label>Employee Name</label>
        <input type="text" value="{{ $user->name }}" readonly>

        <!-- Phone -->
        <label>Phone Number</label>
        <input type="text" value="{{ $user->phone }}" readonly>

        <!-- Location -->
        <label>Current Location</label>
        <input type="text" name="location" placeholder="Enter your current location..." required>

        <!-- Submit Date -->
        <label>Submit Date</label>
        <input type="text" value="{{ now()->format('Y-m-d') }}" readonly>

        <!-- Date Range -->
        <div class="date-fields">
            <div>
                <label>From Date</label>
                <input type="date" name="from_date" id="from_date" required>
            </div>
            <div>
                <label>To Date</label>
                <input type="date" name="to_date" id="to_date" required>
            </div>
        </div>

        <!-- Total Days -->
        <label>Total Days</label>
        <input type="text" id="total_days" readonly>

        <!-- Reason -->
        <label>Reason for Leave</label>
        <textarea name="reason" placeholder="Write your reason clearly..." required></textarea>

        <button type="submit" class="btn btn-submit">Submit Leave Request</button>
    </form>

    <button onclick="window.location='{{ url()->previous() }}'" class="btn btn-back">← Back</button>
</div>

<script>
    // Auto calculate total leave days
    document.getElementById("from_date").addEventListener("change", calcDays);
    document.getElementById("to_date").addEventListener("change", calcDays);

    function calcDays() {
        const from = new Date(document.getElementById("from_date").value);
        const to = new Date(document.getElementById("to_date").value);

        if (from && to && to >= from) {
            const diff = (to - from) / (1000 * 60 * 60 * 24) + 1;
            document.getElementById("total_days").value = diff + " Days";
        } else {
            document.getElementById("total_days").value = "";
        }
    }
</script>

</body>
</html>
