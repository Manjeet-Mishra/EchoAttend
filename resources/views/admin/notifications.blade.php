<x-app-layout>
  <style>
    /* 🔹 Global */
    body {
      font-family: "Segoe UI", Roboto, sans-serif;
      background: #f9fafb;
    }

    h1 {
      background: linear-gradient(90deg, #4f46e5, #6366f1);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 800;
      letter-spacing: 0.5px;
    }

    /* 🔹 Notification List */
    .note {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      padding: 0.9rem 1.2rem;
      box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
      transition: all 0.25s ease-in-out;
      position: relative;
      overflow: hidden;
    }

    .note:hover {
      transform: translateY(-2px) scale(1.01);
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.08);
      background: linear-gradient(90deg, #f9fafb, #ffffff);
    }

    .note::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0;
      width: 4px;
      height: 100%;
      background: linear-gradient(180deg, #6366f1, #4f46e5);
      border-radius: 10px 0 0 10px;
    }

    .time {
      font-size: 0.8rem;
      color: #6b7280;
      float: right;
    }

    .read-btn {
      background: #4f46e5;
      color: #fff;
      font-size: 0.75rem;
      padding: 4px 10px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      transition: all 0.2s ease-in-out;
    }

    .read-btn:hover {
      background: #4338ca;
      transform: scale(1.05);
    }

    /* 🔹 Empty State */
    .empty {
      background: #f3f4f6;
      border: 1px dashed #d1d5db;
      border-radius: 8px;
      padding: 1rem;
      text-align: center;
      color: #6b7280;
      font-style: italic;
    }

    /* 🔹 Responsive */
    @media (max-width: 640px) {
      .note {
        font-size: 0.9rem;
      }
      .time {
        display: block;
        float: none;
        margin-top: 4px;
      }
    }
  </style>

  <div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-3xl mb-6">🔔 Notifications</h1>

    @if($notifications->isEmpty())
      <div class="empty">No notifications found.</div>
    @else
      <ul class="space-y-3">
        @foreach($notifications as $note)
          <li class="note flex justify-between items-center">
            <div>
              {{ $note->message }}
              <span class="time">{{ $note->created_at->diffForHumans() }}</span>
            </div>

            <form action="{{ route('admin.notifications.read', $note->id) }}" method="POST">
              @csrf
              @method('PATCH')
              <button type="submit" class="read-btn">Mark as Read</button>
            </form>
          </li>
        @endforeach
      </ul>
    @endif
  </div>
</x-app-layout>
