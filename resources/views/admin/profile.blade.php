<x-app-layout>
  <style>
    /* 🔹 Global */
    body {
      font-family: "Segoe UI", Roboto, sans-serif;
      background: #f9fafb;
    }

    h1 {
      font-weight: 800;
      letter-spacing: 0.5px;
      background: linear-gradient(90deg, #2563eb, #4f46e5);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* 🔹 Profile Card */
    .profile-card {
      background: #fff;
      border-radius: 14px;
      padding: 2rem;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
      border: 1px solid #e5e7eb;
      transition: all 0.3s ease-in-out;
    }

    .profile-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .profile-item {
      padding: 0.5rem 0;
    }

    .profile-item h2 {
      font-size: 0.9rem;
      font-weight: 600;
      color: #374151;
      margin-bottom: 2px;
    }

    .profile-item p {
      color: #1f2937;
      font-size: 1rem;
    }

    /* 🔹 Buttons */
    .btn {
      padding: 0.6rem 1.2rem;
      font-weight: 600;
      border-radius: 8px;
      transition: all 0.25s ease-in-out;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .btn-edit {
      background: linear-gradient(90deg, #2563eb, #4f46e5);
      color: #fff;
    }

    .btn-edit:hover {
      background: linear-gradient(90deg, #1d4ed8, #4338ca);
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(37, 99, 235, 0.4);
    }

    .btn-logout {
      background: linear-gradient(90deg, #dc2626, #ef4444);
      color: #fff;
    }

    .btn-logout:hover {
      background: linear-gradient(90deg, #b91c1c, #dc2626);
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(220, 38, 38, 0.4);
    }

    /* 🔹 Responsive */
    @media (max-width: 640px) {
      .profile-card {
        padding: 1.2rem;
      }

      .btn {
        flex: 1;
        text-align: center;
      }

      .btn-group {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>

  <div class="p-6 max-w-xl mx-auto">
    <h1 class="text-3xl mb-6">👤 My Profile</h1>

    <div class="profile-card space-y-4">
      <div class="profile-item">
        <h2>Name</h2>
        <p>{{ auth()->user()->name }}</p>
      </div>
      <div class="profile-item">
        <h2>Email</h2>
        <p>{{ auth()->user()->email }}</p>
      </div>

      <div class="flex space-x-4 mt-6 btn-group">
        <a href="{{ route('profile.edit') }}" class="btn btn-edit">✏️ Edit Profile</a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-logout">🚪 Logout</button>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
