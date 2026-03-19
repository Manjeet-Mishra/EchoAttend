<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave History</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "Poppins", Arial, sans-serif;
            background: #f3f4f6;
            padding: 80px 20px 20px;
            margin: 0;
            text-align: center;
        }

        .card {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #2563eb;
            margin-bottom: 15px;
        }

        p {
            color: #4b5563;
            font-size: 16px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background: #2563eb;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        a:hover {
            background: #1e40af;
        }
    </style>
</head>
<body>
    @include('layouts.navigation')

    <div class="card">
        <h2>Leave History</h2>
        <p>This section will display your leave records soon.</p>
        <a href="{{ route('employee.leave.form') }}">← Back to Apply Leave</a>
    </div>
</body>
</html>
