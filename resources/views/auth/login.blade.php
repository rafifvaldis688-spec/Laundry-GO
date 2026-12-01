<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#03152d">
    <title>Masuk — LaundryGo</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; color: #10243c; background: #f3f8fc; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        .login-loading { position:fixed; inset:0; z-index:20; display:grid; place-items:center; overflow:hidden; background:radial-gradient(ellipse at 50% 44%,#07528c 0%,#063663 32%,#031d3b 62%,#020b19 100%); animation:login-loader-dismiss .55s ease 1.15s forwards; }
        .login-loading::before,.login-loading::after { content:""; position:absolute; width:24rem; aspect-ratio:1; border:1px solid #56c2ff22; border-radius:50%; animation:login-orbit 8s linear infinite; }
        .login-loading::after { width:34rem; animation-duration:13s; animation-direction:reverse; }
        .login-loading-content { position:relative; z-index:1; display:grid; justify-items:center; width:min(88vw,440px); color:#f5fbff; text-align:center; animation:login-rise .6s ease both; }
        .login-loading-logo { width:100%; aspect-ratio:3/2; object-fit:contain; filter:drop-shadow(0 14px 32px #009dff42); animation:login-float 2.8s ease-in-out infinite; }
        .login-loading-title { margin:0; font-size:clamp(1rem,3vw,1.2rem); font-weight:700; }
        .login-loading-copy { margin:7px 0 0; color:#b7d9f2; font-size:.86rem; }
        .login-loading-track { width:190px; height:4px; margin-top:23px; overflow:hidden; border-radius:9px; background:#bee5ff30; }
        .login-loading-progress { width:38%; height:100%; border-radius:inherit; background:linear-gradient(90deg,#16a9ff,#a7eaff); box-shadow:0 0 14px #45c0ffbf; animation:login-progress 1.2s ease-in-out infinite; }
        @keyframes login-loader-dismiss { to { opacity:0; visibility:hidden; } }
        @keyframes login-orbit { to { transform:rotate(360deg); } }
        @keyframes login-float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-6px); } }
        @keyframes login-rise { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
        @keyframes login-progress { from { transform:translateX(-110%); } to { transform:translateX(360%); } }
        .login-card { width: min(100%, 430px); padding: 38px; border: 1px solid #e2edf5; border-radius: 24px; background: #fff; box-shadow: 0 24px 80px rgba(10, 50, 83, .1); }
        .brand { display: block; width: 190px; height: 126px; margin: -10px auto 14px; object-fit: contain; border-radius: 14px; }
        h1 { margin: 0; font-size: 1.7rem; letter-spacing: -.04em; text-align: center; }
        .intro { margin: 8px 0 28px; color: #647b91; font-size: .94rem; text-align: center; }
        label { display: block; margin: 18px 0 8px; font-size: .86rem; font-weight: 650; }
        input[type=email], input[type=password] { width: 100%; height: 48px; padding: 0 14px; border: 1px solid #d8e4ed; border-radius: 11px; outline: none; color: #10243c; font: inherit; }
        input:focus { border-color: #168cdf; box-shadow: 0 0 0 3px rgba(22, 140, 223, .13); }
        .remember { display: flex; align-items: center; gap: 9px; margin: 16px 0 22px; color: #526a80; font-size: .88rem; }
        .remember input { accent-color: #087eca; }
        button { width: 100%; height: 49px; border: 0; border-radius: 11px; color: white; background: linear-gradient(100deg, #087eca, #11a9e8); font: inherit; font-weight: 700; cursor: pointer; box-shadow: 0 9px 20px rgba(8, 126, 202, .2); }
        .divider { display: flex; align-items: center; gap: 12px; margin: 20px 0; color: #8a9bac; font-size: .78rem; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background: #e4edf4; }
        .google-button { display: flex; width: 100%; height: 48px; align-items: center; justify-content: center; gap: 11px; border: 1px solid #d8e4ed; border-radius: 11px; color: #24374a; background: #fff; font: inherit; font-weight: 600; text-decoration: none; transition: background .18s, border-color .18s; }
        .google-button:hover { border-color: #b8cbd9; background: #f8fbfd; }
        .google-mark { width: 19px; height: 19px; }
        .error { margin: 12px 0 0; color: #b42318; font-size: .85rem; }
        .status { margin: 0 0 14px; padding: 10px 12px; border-radius: 9px; color: #17663b; background: #eaf8ef; font-size: .86rem; }
        .register-link { margin: 20px 0 0; color: #647b91; font-size: .86rem; text-align: center; }
        .register-link a { color: #087eca; font-weight: 700; text-decoration: none; }
        @media (max-width: 480px) { .login-card { padding: 28px 22px; } .login-loading-logo { width:min(100%,370px); } }
        @media (prefers-reduced-motion:reduce) { .login-loading { animation-duration:.01ms; animation-delay:0s; } .login-loading::before,.login-loading::after,.login-loading-logo,.login-loading-progress { animation-duration:.01ms; animation-iteration-count:1; } }
    </style>
</head>
<body>
    <div class="login-loading" aria-hidden="true">
        <div class="login-loading-content">
            <img class="login-loading-logo" src="{{ asset('images/laundrygo-logo.png') }}" alt="">
            <p class="login-loading-title">Perjalanan laundry jadi lebih mudah</p>
            <p class="login-loading-copy">Menyiapkan halaman login…</p>
            <div class="login-loading-track"><div class="login-loading-progress"></div></div>
        </div>
    </div>
    <main class="login-card">
        <img class="brand" src="{{ asset('images/laundrygo-logo.png') }}" alt="LaundryGo">
        <h1>Selamat datang</h1>
        <p class="intro">Masuk untuk melanjutkan ke LaundryGo.</p>
        @if (session('status'))
            <p class="status">{{ session('status') }}</p>
        @endif
        @error('google') <p class="error">{{ $message }}</p> @enderror
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email') <p class="error">{{ $message }}</p> @enderror
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
            @error('password') <p class="error">{{ $message }}</p> @enderror
            <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit">Masuk</button>
        </form>
        <div class="divider">atau masuk dengan</div>
        <a class="google-button" href="{{ route('google.redirect') }}">
            <svg class="google-mark" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5Z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.73 7.18l7.62 5.91c4.45-4.1 7.15-10.15 7.15-17.56Z"/><path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.13.75-4.59l-7.98-6.19A23.93 23.93 0 0 0 0 24c0 3.87.93 7.53 2.56 10.78l7.97-6.19Z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.89l-7.62-5.91c-2.12 1.42-4.84 2.26-8.28 2.26-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48Z"/></svg>
            Masuk dengan Google
        </a>
        <p class="register-link">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelanggan</a></p>
    </main>
</body>
</html>
