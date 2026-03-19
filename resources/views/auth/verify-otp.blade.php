<x-guest-layout>
    <div class="p-6 max-w-md mx-auto">
        <h2 class="text-xl font-bold mb-4">Verify OTP</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-3">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verify.otp.post') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="block font-medium text-gray-700">Email</label>
                <input type="email" name="email" id="email" class="w-full border px-3 py-2 rounded"
                       required value="{{ old('email') }}">
                @error('email')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="otp" class="block font-medium text-gray-700">OTP</label>
                <input type="text" name="otp" id="otp" class="w-full border px-3 py-2 rounded"
                       required>
                @error('otp')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-primary">Verify OTP</button>
        </form>
    </div>
</x-guest-layout>