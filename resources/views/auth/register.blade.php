<x-guest-layout>
  @push('styles')
  <style>
    /* Form container */
    .form-card {
      background: rgba(255,255,255,0.95);
      padding: 2rem;
      border-radius: 0.75rem;
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }
    
    .form-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    /* Input focus */
    input:focus {
      outline: none;
      border-color: #4f46e5;
      box-shadow: 0 0 0 2px rgba(79,70,229,0.3);
      transition: all 0.3s ease-in-out;
    }

    /* Buttons */
    .btn-primary, .btn-secondary {
      padding: 0.625rem 1.25rem;
      border-radius: 0.5rem;
      font-weight: 500;
      transition: all 0.3s ease-in-out;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      cursor: pointer;
    }

   .btn-primary {
  background-color: #2563eb; /* Blue */
  color: #ffffff; /* White text */
  border: 1px red solid ;
}
.btn-primary:hover {
  background-color: #1d4ed8; /* Darker blue */
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(37,99,235,0.4);
}


    .btn-secondary {
      background-color: #f3f4f6;
      color: #1f2937;
    }
    .btn-secondary:hover {
      background-color: #e5e7eb;
      transform: scale(1.03);
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    /* Links */
    a.styled-link {
      color: #4f46e5;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease-in-out;
    }
    a.styled-link:hover {
      text-decoration: underline;
      color: #6366f1;
      transform: scale(1.05);
    }

    /* Error messages */
    .error-msg {
      color: #dc2626;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }

    /* Flash message */
    .flash-appear {
      animation: fadeSlide 0.8s ease forwards;
    }

    @keyframes fadeSlide {
      0% {opacity: 0; transform: translateY(-10px);}
      100% {opacity: 1; transform: translateY(0);}
    }

    /* Responsive tweaks */
    @media (max-width: 640px) {
      .form-card { padding: 1.5rem; }
      .flex-end { flex-direction: column; gap: 0.5rem; align-items: flex-start; }
      footer {
        font-size: 12px;
        padding: 8px;
      }
    }
    
  </style>
  @endpush

  <div class="p-6 max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Register</h1>

    <div class="form-card">
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
          <label for="name" class="block font-medium text-gray-700">Name</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                 class="block mt-1 w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm">
          @error('name')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
          <label for="email" class="block font-medium text-gray-700">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                 class="block mt-1 w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm">
          @error('email')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <!-- Phone -->
        <div class="mb-4">
          <label for="phone" class="block font-medium text-gray-700">Phone Number</label>
          <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required
                 class="block mt-1 w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm">
          @error('phone')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <!-- Company Code -->
        <div class="mb-4">
          <label for="company_code" class="block font-medium text-gray-700">Company Code</label>
          <input id="company_code" type="text" name="company_code" value="{{ old('company_code') }}" required
                 class="block mt-1 w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm">
          @error('company_code')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
          <label for="password" class="block font-medium text-gray-700">Password</label>
          <input id="password" type="password" name="password" required autocomplete="new-password"
                 class="block mt-1 w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm">
          @error('password')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
          <label for="password_confirmation" class="block font-medium text-gray-700">Confirm Password</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                 class="block mt-1 w-full border border-gray-300 rounded-md px-3 py-2 shadow-sm">
          @error('password_confirmation')<div class="error-msg">{{ $message }}</div>@enderror
        </div>

        <div class="flex justify-end mt-4 flex-end">
          <a href="{{ route('login') }}" class="styled-link">Already registered?</a>
          <button type="submit" class="btn-primary ml-3">Register</button>

        </div>
      </form>
    </div>
  </div>
  <!--<footer>-->
  <!--  © 2025 ECHOATTEND | A venture of RS Integrators Pvt. Ltd. | All rights reserved-->
  <!--</footer>-->
</x-guest-layout>
