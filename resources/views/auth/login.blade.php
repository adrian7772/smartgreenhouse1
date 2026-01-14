<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk — Smart Greenhouse</title>
  <link rel="icon" href="{{ asset('assets/images/logos/favicon.ico') }}">
  <link href="{{ asset('assets/css/styles.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

  <style>
    :root{
      --sg-ink:#0f172a;
      --sg-muted:#64748b;
      --sg-line:rgba(15,23,42,.10);
      --sg-card:rgba(255,255,255,.78);
      --sg-glass:rgba(255,255,255,.62);
      --sg-shadow: 0 18px 50px rgba(2, 6, 23, .10);
      --sg-radius:18px;
      --sg-radius-sm:14px;
      --sg-focus: 0 0 0 .25rem rgba(34,197,94,.18);
    }

    body{
      color: var(--sg-ink);
    }

    .auth-wrapper{
      min-height:100vh;
      position:relative;
      overflow:hidden;
      background:
        radial-gradient(900px 500px at 15% 15%, rgba(34,197,94,.18), transparent 55%),
        radial-gradient(800px 520px at 85% 20%, rgba(56,189,248,.18), transparent 55%),
        radial-gradient(900px 520px at 60% 90%, rgba(16,185,129,.14), transparent 55%),
        linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);
    }

    .auth-wrapper:before{
      content:"";
      position:absolute; inset:-2px;
      background-image: radial-gradient(rgba(2,6,23,.05) 1px, transparent 1px);
      background-size: 18px 18px;
      opacity:.35;
      pointer-events:none;
    }

    .auth-shell{
      position:relative;
      z-index:1;
      width:100%;
      max-width: 980px;
      margin: 0 auto;
      padding: 24px 12px;
    }

    .brand{
      display:flex;
      align-items:center;
      justify-content:center;
      gap:12px;
      text-decoration:none;
      color: var(--sg-ink);
      font-weight: 800;
      letter-spacing: .2px;
    }
    .brand img{ height: 30px; }
    .brand span{ font-size: 1.05rem; }

    .hero{
      text-align:center;
      margin-bottom: 18px;
      color: var(--sg-muted);
      font-size: .95rem;
    }

    .auth-card{
      border: 1px solid var(--sg-line);
      border-radius: var(--sg-radius);
      background: var(--sg-card);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: var(--sg-shadow);
      overflow:hidden;
    }

    .auth-card .card-body{
      padding: 26px;
    }

    @media (min-width: 768px){
      .auth-card .card-body{
        padding: 34px 40px;
      }
    }

    .auth-title{
      font-weight: 800;
      margin-bottom: 6px;
      letter-spacing: -.2px;
    }

    .auth-subtitle{
      color: var(--sg-muted);
      margin-bottom: 22px;
    }

    .divider{
      height: 1px;
      background: rgba(15,23,42,.08);
      margin: 18px 0 22px;
    }

    .form-label{
      font-weight: 700;
      color: rgba(15,23,42,.85);
      margin-bottom: 8px;
      font-size: .92rem;
    }

    .form-control{
      border-radius: var(--sg-radius-sm);
      border: 1px solid rgba(15,23,42,.12);
      padding: .78rem .95rem;
      transition: box-shadow .15s ease, border-color .15s ease, transform .15s ease;
      background: rgba(255,255,255,.9);
    }
    .form-control::placeholder{ color: rgba(100,116,139,.75); }
    .form-control:focus{
      border-color: rgba(34,197,94,.45);
      box-shadow: var(--sg-focus);
      transform: translateY(-1px);
    }

    .input-group .btn{
      border-radius: var(--sg-radius-sm);
      border: 1px solid rgba(15,23,42,.12);
      background: rgba(255,255,255,.82);
    }
    .input-group .btn:hover{
      background: rgba(255,255,255,.95);
    }

    .input-group > .form-control{
      border-top-right-radius: 0;
      border-bottom-right-radius: 0;
    }
    .input-group > .btn{
      border-top-left-radius: 0;
      border-bottom-left-radius: 0;
      padding: 0 14px;
    }

    .form-check-label{
      color: rgba(15,23,42,.72);
      font-size: .92rem;
    }

    .btn-primary{
      border-radius: 14px;
      padding: .9rem 1rem;
      font-weight: 800;
      letter-spacing: .2px;
      box-shadow: 0 10px 24px rgba(34,197,94,.18);
    }
    .btn-primary:hover{
      transform: translateY(-1px);
    }
    .btn-primary:active{
      transform: translateY(0);
    }

    .alert{
      border-radius: 14px;
      border: 1px solid rgba(239,68,68,.18);
      background: rgba(254,242,242,.75);
      color: rgba(127,29,29,.95);
    }

    .input-group.has-validation .invalid-feedback{
      display:none;
      width:100%;
      margin-top: .35rem;
    }
    .input-group.has-validation .is-invalid ~ .invalid-feedback{
      display:block;
    }

    .auth-footer{
      text-align:center;
      color: rgba(100,116,139,.85);
      font-size: .85rem;
      margin-top: 16px;
    }

    .pill{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding: 6px 10px;
      border-radius: 999px;
      border: 1px solid rgba(15,23,42,.10);
      background: rgba(255,255,255,.55);
      color: rgba(100,116,139,.9);
      font-size: .85rem;
    }

.sg-logo-gif{
  height: 30px;
  width: auto;
  object-fit: contain;
  image-rendering: auto;
  transition: transform .25s ease;
}

.sg-brand-text{
  font-weight: 800;
  letter-spacing: .2px;
  color: #366460
}

.brand:hover .sg-logo-gif{
  transform: scale(1.06);
}

  </style>
</head>
<body>

  <div class="auth-wrapper d-flex align-items-center justify-content-center px-3">
    <div class="auth-shell">
      <div class="text-center mb-4">
       <a class="brand" href="#">
  <img
    src="{{ asset('assets/images/logos/logo.gif') }}"
    alt="Smart Greenhouse Logo"
    class="sg-logo-gif">
  <span class="sg-brand-text">Smart Greenhouse</span>
</a>

        <div class="hero mt-2">
          <span class="pill">
            <i class="ti ti-leaf"></i>
            Dashboard Monitoring & Kontrol Rumah Hijau Otomatis
          </span>
        </div>
      </div>

      <div class="card auth-card mx-auto" style="max-width: 460px;">
        <div class="card-body">

          <h4 class="auth-title">Selamat datang kembali 👋</h4>
          <p class="auth-subtitle">Masuk untuk mengakses dashboard.</p>

          @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
            <div class="alert d-flex align-items-center" role="alert">
              <i class="ti ti-alert-circle me-2"></i>
              <div>Terjadi kesalahan. Periksa kembali data login kamu.</div>
            </div>
          @endif

          <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf

            {{-- Email --}}
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                autofocus
                placeholder="nama@contoh.com">
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>

              <div class="input-group has-validation">
                <input
                  type="password"
                  id="password"
                  name="password"
                  class="form-control @error('password') is-invalid @enderror"
                  required
                  autocomplete="current-password"
                  placeholder="••••••••">

                <button
                  class="btn"
                  type="button"
                  id="togglePassword"
                  tabindex="-1"
                  aria-label="Tampilkan password"
                  aria-pressed="false">
                  <i class="ti ti-eye"></i>
                </button>

                @error('password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mb-3 form-check">
              <input
                type="checkbox"
                class="form-check-input"
                id="remember"
                name="remember"
                {{ old('remember') ? 'checked' : '' }}>
              <label class="form-check-label" for="remember">Ingat saya</label>
            </div>

            <div class="d-grid mt-3">
              <button class="btn btn-primary btn-lg" type="submit">
                <span class="me-1"><i class="ti ti-login-2"></i></span> Masuk
              </button>
            </div>
          </form>

        </div>
      </div>

      <p class="auth-footer mb-0">
        &copy; {{ date('Y') }} Smart Greenhouse
      </p>
    </div>
  </div>

  <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
  <script src="{{ asset('assets/js/app.min.js') }}"></script>

  <script>
    (function () {
      const btn = document.getElementById('togglePassword');
      const input = document.getElementById('password');
      if (!btn || !input) return;

      btn.addEventListener('click', () => {
        const isPwd = input.type === 'password';
        input.type = isPwd ? 'text' : 'password';

        btn.setAttribute('aria-pressed', String(isPwd));
        btn.setAttribute('aria-label', isPwd ? 'Sembunyikan password' : 'Tampilkan password');
        btn.innerHTML = isPwd ? '<i class="ti ti-eye-off"></i>' : '<i class="ti ti-eye"></i>';
      });
    })();
  </script>
</body>
</html>
