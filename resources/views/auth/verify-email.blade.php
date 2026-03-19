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
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border px-3 py-2 rounded" required>
                @error('email')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label>OTP</label>
                <input type="text" name="otp" class="w-full border px-3 py-2 rounded" required>
                @error('otp')<div class="text-red-600 text-sm">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn-primary">Verify OTP</button>
        </form>

        <form method="POST" action="{{ route('verify.otp.resend') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn-secondary">Resend OTP</button>
        </form>
    </div>
</x-guest-layout>