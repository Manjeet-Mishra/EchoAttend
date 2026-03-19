<x-app-layout>
<hr>
<div style="display: flex; height: 100%; min-height: 85vh;">

  <!-- Sidebar -->
  <aside style="width: 260px; background:#1e293b; padding:20px; border-right:1px solid #334155;">
    <h2 style="color:#93c5fd; font-size:18px; margin-bottom:20px;">⚙️ Settings Menu</h2>
    <nav style="display:flex; flex-direction:column; gap:10px;">
      <a href="{{ route('admin.appearance') }}" style="color:white; text-decoration:none; padding:10px; border-radius:6px; background:#334155;">
        🎨 Appearance & Branding
      </a>
      <a href="#" style="color:#e2e8f0; text-decoration:none; padding:10px; border-radius:6px;">💾 Backup & Data Controls</a>
      <a href="#" style="color:#e2e8f0; text-decoration:none; padding:10px; border-radius:6px;">🔔 Notification Preferences</a>
      <a href="#" style="color:#e2e8f0; text-decoration:none; padding:10px; border-radius:6px;">🧑‍💼 Admin Access Control</a>
      <a href="#" style="color:#e2e8f0; text-decoration:none; padding:10px; border-radius:6px;">🏝️ Leave Management</a>
      <a href="#" style="color:#e2e8f0; text-decoration:none; padding:10px; border-radius:6px;">🕒 Attendance Configuration</a>
      <a href="#" style="color:#e2e8f0; text-decoration:none; padding:10px; border-radius:6px;">⚙️ General Settings</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main style="flex:1; background:#0f172a; color:#f8fafc; padding:30px;">
    <h1 style="font-size:22px; margin-bottom:10px;">Admin Settings</h1>
    <p style="color:#9ca3af;">Select a category from the sidebar to manage specific configurations.</p>
  </main>

</div>
</x-app-layout>
