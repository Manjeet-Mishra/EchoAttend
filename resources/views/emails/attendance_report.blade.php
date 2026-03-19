<h2>Monthly Attendance Report</h2>

<p>Hello {{ $data['name'] }},</p>

<p>Your attendance summary for <strong>{{ $data['month'] }}</strong></p>

<table border="1" cellpadding="8">
<tr>
<td>Total Days</td>
<td>{{ $data['totalDays'] }}</td>
</tr>

<tr>
<td>Working Days</td>
<td>{{ $data['workingDays'] }}</td>
</tr>

<tr>
<td>Present</td>
<td>{{ $data['present'] }}</td>
</tr>

<tr>
<td>Absent</td>
<td>{{ $data['absent'] }}</td>
</tr>

<tr>
<td>Leave</td>
<td>{{ $data['leave'] }}</td>
</tr>
</table>

<p>Regards,<br>HR Team</p>