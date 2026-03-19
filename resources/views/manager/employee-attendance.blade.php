@extends('layouts.app')

@section('content')
<div style="max-width:900px; margin:auto; background:#fff; padding:25px; border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1);">
    <h2 style="color:#333;">📋 {{ $employee->name }}'s Attendance</h2>
    <p style="color:#777;">Email: {{ $employee->email }}</p>

    <hr style="margin:15px 0;">

    @include('admin.employee.attendance', ['attendance' => $attendance])

    <div style="margin-top:20px;">
        <a href="{{ route('manager.dashboard') }}" 
           style="background:#6c757d; color:#fff; padding:10px 16px; border-radius:6px; text-decoration:none;">
           ⬅ Back to Dashboard
        </a>
    </div>
</div>
@endsection
