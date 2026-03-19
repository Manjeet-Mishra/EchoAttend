<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Organisation Registration | EchoAttend</title>

  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('{{ asset('images/admin_page_bg.jpg') }}') no-repeat center center fixed;
      background-size: cover;
    }

    .main {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
      text-align: center;
    }

    .card {
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 2rem;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    }

    h2 {
      font-size: 1.6rem;
      color: #fff;
      margin-bottom: 1.5rem;
    }

    label {
      color: #f9fafb;
      font-size: 0.9rem;
      display: block;
      margin-bottom: 0.3rem;
      text-align: left;
    }

    input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 10px;
      border: 1px solid #d1d5db;
      outline: none;
      transition: 0.2s;
      margin-bottom: 1rem;
    }

    input:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.4);
    }

    button {
      width: 100%;
      background: linear-gradient(135deg, #2563eb, #1d4ed8);
      color: #fff;
      padding: 14px;
      font-weight: bold;
      border-radius: 12px;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: linear-gradient(135deg, #1d4ed8, #1e40af);
      transform: translateY(-1px);
    }

    .error {
      color: #fca5a5;
      font-size: 0.8rem;
      margin-top: -0.5rem;
      margin-bottom: 0.8rem;
      text-align: left;
    }

    footer {
      text-align: center;
      font-size: 13px;
      color: #e5e7eb;
      padding: 12px;
      background: rgba(0, 0, 0, 0.4);
    }

    /* ✅ Responsive tweaks */
    @media (max-width: 480px) {
      .card {
        padding: 1.5rem;
      }

      h2 {
        font-size: 1.3rem;
      }

      input {
        padding: 10px 12px;
      }

      button {
        padding: 12px;
        font-size: 15px;
      }

      footer {
        font-size: 12px;
        padding: 8px;
      }
    }
  </style>
</head>

<body>
  <div class="main">
    <img src="{{ asset('images/EchoAttend_transparent.png') }}" alt="Company Logo" style="height:90px; margin-bottom:20px;">

    <div class="card">
      <h2>Organisation Registration</h2>

      <!-- Success message -->
      @if(session('success'))
      <div style="background:#16a34a; color:white; padding:10px; border-radius:6px; margin-bottom:15px;">
        {{ session('success') }}
      </div>
      @endif

      <!-- Error summary -->
      @if ($errors->any())
      <div style="background:#dc2626; color:white; padding:10px; border-radius:6px; margin-bottom:15px;">
        Please fix the errors below.
      </div>
      @endif

      <form action="{{ route('organisation.register.submit') }}" method="POST" novalidate>
        @csrf

        <!-- Organisation Name -->
        <label for="organisation_name">Name of Organisation</label>
        <input type="text" name="organisation_name" id="organisation_name"
          value="{{ old('organisation_name') }}" required autocomplete="organization">
        @error('organisation_name')
        <p class="error">{{ $message }}</p>
        @enderror

        <!-- Referral Code (Optional) -->
        <label for="referral_code">Referral Code <span style="color:#9ca3af;">(Optional)</span></label>
        <input type="text" name="referral_code" id="referral_code"
          value="{{ old('referral_code', 'ECHOREF01') }}">
        @error('referral_code')
        <p class="error">{{ $message }}</p>
        @enderror

        <!-- Contact Email -->
        <label for="contact_email">Company Email</label>
        <input type="email" name="contact_email" id="contact_email"
          value="{{ old('contact_email') }}" required autocomplete="email">
        @error('contact_email')
        <p class="error">{{ $message }}</p>
        @enderror

        <!-- Contact Phone -->
        <label for="contact_phone">Company Phone Number</label>
        <input type="tel" name="contact_phone" id="contact_phone"
          value="{{ old('contact_phone') }}" required autocomplete="tel">
        @error('contact_phone')
        <p class="error">{{ $message }}</p>
        @enderror

        <!-- Password -->
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required
          placeholder="Min 10 chars, include number & special char" autocomplete="new-password">
        @error('password')
        <p class="error">{{ $message }}</p>
        @enderror

        <!-- Confirm Password -->
        <label for="password_confirmation">Re-enter Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required
          placeholder="Re-enter password" autocomplete="new-password">

        <!-- Submit Button -->
        <button type="submit">Register Organisation</button>
        <a href="{{ route('home') }}" 
   style="display:inline-block; margin-top:15px; text-decoration:none; 
          background:#6b7280; color:white; padding:12px; 
          border-radius:12px; width:100%; text-align:center; 
          font-weight:bold; transition:0.3s;">
   ← Back to Home
</a>
        
      </form>
    </div>
  </div>

  <footer>
    © 2025 ECHOATTEND | A venture of RS Integrators Pvt. Ltd. | All rights reserved
  </footer>
</body>

</html>
