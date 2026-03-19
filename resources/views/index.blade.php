<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EchoAttend</title>

  <!-- ✅ PWA REQUIRED META -->
  <link rel="manifest" href="/manifest.json">
  <meta name="theme-color" content="#0d6efd">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">

  <!-- ✅ Correct Apple Icon -->
  <link rel="apple-touch-icon" href="/icons/icon-192.png">

  <!-- ✅ Inbuilt CSS -->
  <style>
    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      font-family: Arial, sans-serif;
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

    .main img {
      max-width: 60%;
      margin-bottom: 25px;
    }

    .buttons {
      display: flex;
      flex-direction: column;
      gap: 15px;
      width: 90%;
      max-width: 300px;
    }

    .buttons a {
      padding: 14px;
      border-radius: 12px;
      font-size: 16px;
      text-decoration: none;
      font-weight: bold;
      color: #fff;
      box-shadow: 0 4px 8px rgba(0,0,0,.2);
    }

    .register { background: #2563eb; }
    .login { background: #1f2937; }

    .register:hover { background: #1e40af; }
    .login:hover { background: #111827; }
  </style>
</head>

<body>

  <div class="main">
    <img src="{{ asset('images/EchoAttend_transparent.png') }}" alt="EchoAttend Logo">

    <div class="buttons">
      <a href="#" id="orgRegisterBtn" class="register">🔒 Organisation Registration</a>
      <a href="{{ route('login') }}" class="login">Login as User</a>
    </div>
  </div>

  <!-- ✅ SERVICE WORKER (REQUIRED FOR INSTALL) -->
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js')
          .then(reg => console.log('SW Registered:', reg.scope))
          .catch(err => console.log('SW Failed:', err));
      });
    }

    // ❌ DO NOT block install prompt (VERY IMPORTANT)
    // beforeinstallprompt intentionally REMOVED

    // PIN Protected Organisation Registration
    document.getElementById('orgRegisterBtn').addEventListener('click', function(e) {
      e.preventDefault();
      const pin = prompt("Enter PIN to access Organisation Registration:");
      if (pin === "echo@53815") {
        window.location.href = "{{ route('organisation.register') }}";
      } else {
        alert("❌ Incorrect PIN. Access denied.");
      }
    });
  </script>

</body>
</html>
