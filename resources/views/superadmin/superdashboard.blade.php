{{-- resources/views/superadmin/dashboard.blade.php --}}

<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('Super Admin Dashboard') }}
    </h2>
  </x-slot>

  <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

      {{-- Search --}}
      <form method="GET" action="{{ route('super.dashboard') }}" class="mb-4">

        <input type="text" name="search" value="{{ request('search') }}"
          placeholder="Search by Company Code..."
          class="border rounded px-3 py-2 w-1/3">
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Search</button>
      </form>

      {{-- Table --}}
      <table class="table-auto w-full border-collapse border border-gray-300">
        <thead>
          <tr class="bg-gray-100">
            <th class="border px-4 py-2">Company Name</th>
            <th class="border px-4 py-2">Company Code</th>
            <th class="border px-4 py-2">Users Count</th>
            <th class="border px-4 py-2">Admin Name</th>
            <th class="border px-4 py-2">Contact Email</th>
            <th class="border px-4 py-2">Contact Phone</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($organisations as $org)
          <tr>
            <td class="border px-4 py-2">{{ $org->organisation_name }}</td>
            <td class="border px-4 py-2">{{ $org->company_code }}</td>
            <td class="border px-4 py-2">{{ $org->users_count }}</td>
            <td class="border px-4 py-2">
              {{ $admins->where('company_id', $org->id)->first()->name ?? 'N/A' }}
            </td>
            <td class="border px-4 py-2">{{ $org->contact_email }}</td>
            <td class="border px-4 py-2">{{ $org->contact_phone }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      {{-- Profile & Logout --}}
      <div class="mt-6 flex justify-end space-x-4">
        <a href="{{ route('profile.edit') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Logout</button>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>