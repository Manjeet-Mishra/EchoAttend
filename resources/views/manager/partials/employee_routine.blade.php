<table class="min-w-full text-sm border">
    <thead class="bg-gray-100">
        <tr>
            <th>#</th>
            <th>Site</th>
            <th>Complaint</th>
            <th>Date</th>
            <th>In Time</th>
            <th>Out Time</th>
            <th>In Image</th>
            <th>Out Image</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($visits as $i => $visit)
        <tr class="border-b">
            <td>{{ $i+1 }}</td>
            <td>{{ $visit->site_name ?? '—' }}</td>
            <td>{{ $visit->complain_number ?? '—' }}</td>
            <td>{{ $visit->visit_date }}</td>
            <td>{{ $visit->in_time ?? '—' }}</td>
            <td>{{ $visit->out_time ?? '—' }}</td>
            <td>
                @if($visit->in_image)
                    <img src="{{ asset('storage/'.$visit->in_image) }}" class="w-10 h-10 rounded border">
                @endif
            </td>
            <td>
                @if($visit->out_image)
                    <img src="{{ asset('storage/'.$visit->out_image) }}" class="w-10 h-10 rounded border">
                @endif
            </td>
            <td>{{ ucfirst($visit->status) }}</td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center text-gray-500 py-2">No visits found</td></tr>
        @endforelse
    </tbody>
</table>
