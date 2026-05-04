<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SwiftMail — Login</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --ink: #2c2c2c; --white: #ffffff; --yellow: #fef9e7;
      --yellow-border: #f5e4a0; --accent: #e05252; --accent-light: #fff0f0;
      --blue-accent: #5ba4cf; --blue-hint: #e8f4fd; --muted: #8a8a8a;
      --shadow-lg: 0 8px 32px rgba(0,0,0,0.10);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: var(--yellow); min-height: 100vh; display: flex; align-items: center; justify-content: center; }

    .login-card { background: var(--white); border: 1px solid var(--yellow-border); border-radius: 12px; padding: 48px 44px; width: 100%; max-width: 420px; box-shadow: var(--shadow-lg); }

    .brand { text-align: center; margin-bottom: 36px; }
    .brand-logo { font-family: 'DM Serif Display', serif; font-size: 28px; color: var(--ink); letter-spacing: -0.5px; }
    .brand-logo span { color: var(--accent); }
    .brand-sub { font-size: 12px; color: var(--muted); letter-spacing: 2px; text-transform: uppercase; margin-top: 4px; }

    .field-group { margin-bottom: 18px; }
    label { display: block; font-size: 13px; font-weight: 500; color: var(--ink); margin-bottom: 7px; }

    input[type="email"], input[type="password"] {
      width: 100%; font-family: 'DM Sans', sans-serif; font-size: 14px;
      color: var(--ink); background: var(--white); border: 1.5px solid var(--yellow-border);
      border-radius: 6px; padding: 11px 14px; outline: none; transition: border-color 0.2s, box-shadow 0.2s;
    }
    input:focus { border-color: var(--blue-accent); box-shadow: 0 0 0 3px var(--blue-hint); }
    input.input-error { border-color: var(--accent) !important; box-shadow: 0 0 0 3px #fde8e8 !important; }

    .btn-login { width: 100%; padding: 13px; font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 600; border: none; border-radius: 6px; background: var(--accent); color: var(--white); cursor: pointer; transition: all .2s; margin-top: 8px; }
    .btn-login:hover { background: #c94444; }
    .btn-login:active { transform: scale(.98); }

    /* Notif bar error */
    .error-box {
      display: none; align-items: center; gap: 10px;
      background: var(--accent-light); border: 1px solid #f5c0c0;
      border-radius: 6px; padding: 11px 14px;
      font-size: 13px; color: var(--accent);
      margin-bottom: 18px;
      animation: slideDown .2s ease;
    }
    .error-box.show { display: flex; }
    .error-icon { font-size: 15px; flex-shrink: 0; }
    @keyframes slideDown { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }

    .footer-note { text-align: center; font-size: 12px; color: var(--muted); margin-top: 24px; }
    .swal-toast-login { font-family: 'DM Sans', sans-serif !important; border-radius: 10px !important; font-size: 13px !important; }
    .swal-toast-login .swal2-title { font-size: 14px !important; font-weight: 600 !important; }
    .swal-toast-login .swal2-html-container { font-size: 12px !important; margin: 0 !important; }
  </style>
</head>
<body>
<div class="login-card">
  <div class="brand">
    <div class="brand-logo">Swift<span>Mail</span></div>
    <div class="brand-sub">Email Marketing</div>
  </div>

  {{-- Notif bar error --}}
  <div class="error-box @if($errors->any() || session('error')) show @endif" id="errorBox">
    <span class="error-icon">⚠️</span>
    <span id="errorMsg">
      @if(session('error'))
        {{ session('error') }}
      @elseif($errors->any())
        {{ $errors->first() }}
      @endif
    </span>
  </div>

  <form method="POST" action="{{ route('login.post') }}" onsubmit="return validateForm()">
    @csrf
    <div class="field-group">
      <label>Email</label>
      <input type="email" name="email" id="inputEmail" placeholder="Masukan Email Anda" value="{{ old('email') }}" autofocus />
    </div>
    <div class="field-group">
      <label>Password</label>
      <input type="password" name="password" id="inputPassword" placeholder="Masukan Password Anda" />
    </div>
    <button type="submit" class="btn-login">Masuk →</button>
  </form>

  <div class="footer-note">Hanya admin yang bisa mengakses SwiftMail</div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function showError(msg) {
    const box = document.getElementById('errorBox');
    document.getElementById('errorMsg').textContent = msg;
    box.classList.remove('show');
    void box.offsetWidth; // restart animasi
    box.classList.add('show');
  }

  function validateForm() {
    const email    = document.getElementById('inputEmail').value.trim();
    const password = document.getElementById('inputPassword').value.trim();
    const emailEl  = document.getElementById('inputEmail');
    const passEl   = document.getElementById('inputPassword');

    // Reset
    emailEl.classList.remove('input-error');
    passEl.classList.remove('input-error');

    if (!email && !password) {
      showError('Email dan password tidak boleh kosong.');
      emailEl.classList.add('input-error');
      passEl.classList.add('input-error');
      emailEl.focus();
      return false;
    }
    if (!email) {
      showError('Email tidak boleh kosong.');
      emailEl.classList.add('input-error');
      emailEl.focus();
      return false;
    }
    if (!password) {
      showError('Password tidak boleh kosong.');
      passEl.classList.add('input-error');
      passEl.focus();
      return false;
    }

    return true;
  }

  // Hilangkan border merah saat user mulai mengetik
  document.getElementById('inputEmail').addEventListener('input', function() {
    this.classList.remove('input-error');
  });
  document.getElementById('inputPassword').addEventListener('input', function() {
    this.classList.remove('input-error');
  });

  // Toast logout
  @if(session('logout_success'))
  Swal.mixin({
    toast: true, position: 'top-end',
    showConfirmButton: false, timer: 3000, timerProgressBar: true,
    width: '320px', customClass: { popup: 'swal-toast-login' },
  }).fire({ title: 'Berhasil Logout', text: 'Sampai jumpa lagi! 👋', icon: 'success' });
  @endif
</script>
</body>
</html>