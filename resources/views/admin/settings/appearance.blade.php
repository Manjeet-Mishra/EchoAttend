<x-app-layout>
<div style="display:flex; min-height:85vh; height:100%;">

  <!-- Sidebar -->
  <aside id="sidebar" style="width:260px; padding:20px; border-right:1px solid #334155;">
    <h2 style="font-size:18px; margin-bottom:20px;">⚙️ Settings Menu</h2>
    <nav style="display:flex; flex-direction:column; gap:10px;">
      <a href="{{ route('admin.appearance') }}" style="text-decoration:none; padding:10px; border-radius:6px;">🎨 Appearance & Branding</a>
      <a href="#">💾 Backup & Data Controls</a>
      <a href="#">🔔 Notification Preferences</a>
      <a href="#">🧑‍💼 Admin Access Control</a>
      <a href="#">🏝️ Leave Management</a>
      <a href="#">🕒 Attendance Configuration</a>
      <a href="#">⚙️ General Settings</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main id="mainContent" style="flex:1; padding:30px;">
    <h1 style="font-size:22px; margin-bottom:20px;">🎨 Appearance & Branding</h1>

    <!-- Theme Selection -->
    <div class="card" style="padding:20px; border-radius:10px; max-width:600px; margin-bottom:25px;">
      <h3 style="margin-bottom:10px;">Theme Mode</h3>
      <form id="themeForm" style="display:flex; flex-direction:column; gap:10px;">
        <label><input type="radio" name="theme" value="default"> Default (Background Image)</label>
        <label><input type="radio" name="theme" value="light"> Light Mode</label>
        <label><input type="radio" name="theme" value="dark"> Dark Mode</label>
      </form>
    </div>

    <!-- Company Logo Upload -->
    <div class="card" style="padding:20px; border-radius:10px; max-width:600px;">
      <h3 style="margin-bottom:10px;">Company Logo</h3>
      <input type="file" id="logoUpload" accept="image/*"
             style="padding:10px; border:none; border-radius:6px; cursor:pointer; width:100%;">
      <p style="font-size:13px; margin-top:8px;">Upload your company logo to appear on dashboards and reports.</p>
    </div>

  </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const theme = localStorage.getItem("themeMode") || "default";
    applyTheme(theme);

    // When radio button clicked
    document.querySelectorAll('input[name="theme"]').forEach(radio => {
        radio.addEventListener('change', e => {
            localStorage.setItem("themeMode", e.target.value);
            applyTheme(e.target.value);
        });
    });
});

function applyTheme(mode) {
    const body = document.body;
    const main = document.getElementById('mainContent');
    const aside = document.getElementById('sidebar');
    const cards = document.querySelectorAll('.card');
    const headings = document.querySelectorAll('h1, h2, h3, label, p, a');

    // Reset
    body.style.background = '';
    main.style.background = '';
    aside.style.background = '';
    body.style.color = '';
    main.style.color = '';
    aside.style.color = '';
    cards.forEach(c => c.style.background = '');
    headings.forEach(h => h.style.color = '');

    if (mode === 'dark') {
        // 🌙 DARK MODE
        body.style.background = '#0f172a';
        main.style.background = '#0f172a';
        main.style.color = '#D13D1F';
        aside.style.background = '#1e293b';
        aside.style.color = '#e2e8f0';
        cards.forEach(c => c.style.background = '#1e293b');
        headings.forEach(h => h.style.color = '#D13D1F');

        // ✅ If current page is admin/dashboard, make text black
        if (window.location.pathname.includes('admin/dashboard')) {
            main.style.color = '#000000';
            headings.forEach(h => h.style.color = '#000000');
        }
    } 
    else if (mode === 'light') {
        // ☀️ LIGHT MODE
        body.style.background = '#f9fafb';
        main.style.background = '#f9fafb';
        main.style.color = '#0f172a';
        aside.style.background = '#f1f5f9';
        aside.style.color = '#0f172a';
        cards.forEach(c => c.style.background = '#fff');
        headings.forEach(h => h.style.color = '#0f172a');
    } 
    else {
        // 🖼️ DEFAULT MODE
        body.style.background = "url('{{ asset('images/admin_page_bg.jpg') }}') no-repeat center center fixed";
        body.style.backgroundSize = "cover";
        main.style.background = 'rgba(255,255,255,0.85)';
        main.style.color = '#0f172a';
        aside.style.background = 'rgba(30,41,59,0.85)';
        aside.style.color = '#e2e8f0';
        cards.forEach(c => c.style.background = 'rgba(255,255,255,0.9)');
        headings.forEach(h => h.style.color = '#0f172a');
    }

    // Update selected radio
    document.querySelectorAll('input[name="theme"]').forEach(radio => {
        radio.checked = (radio.value === mode);
    });
}
</script>
</x-app-layout>
