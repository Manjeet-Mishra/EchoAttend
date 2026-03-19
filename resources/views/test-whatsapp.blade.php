<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl">Send WhatsApp Test</h2>
  </x-slot>

  <div class="p-6">

    {{-- ✅ Success Message --}}
    @if (session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
      {{ session('success') }}
    </div>
    @endif

    {{-- ❌ Error Message --}}
    @if (session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
      {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('whatsapp.send') }}" method="POST">
      @csrf
      <div class="mb-4">
        <label class="block">Phone Number (with country code)</label>
        <input type="text" name="to" class="border rounded px-3 py-2 w-full" placeholder="91XXXXXXXXXX" required>
      </div>
      <div class="mb-4">
        <label class="block">Message</label>
        <textarea name="message" class="border rounded px-3 py-2 w-full" rows="3" required>Hello from Laravel!</textarea>
      </div>
      <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Send Message</button>
    </form>
  </div>
</x-app-layout>