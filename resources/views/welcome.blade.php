<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#03152d">
    <meta http-equiv="refresh" content="2;url={{ route('login') }}">
    <title>LaundryGo</title>
    <style>
        :root { color-scheme: dark; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        * { box-sizing: border-box; }
        html, body { width: 100%; min-height: 100%; margin: 0; }
        body { min-height: 100svh; overflow: hidden; background: #03152d; color: #f5fbff; }
        .loading-screen {
            position: fixed; inset: 0; display: grid; place-items: center; overflow: hidden;
            background: radial-gradient(ellipse at 50% 44%, #07528c 0%, #063663 28%, #031d3b 57%, #020b19 100%);
        }
        .loading-screen::before, .loading-screen::after { content: ""; position: absolute; width: 24rem; aspect-ratio: 1; border: 1px solid rgba(86, 194, 255, .13); border-radius: 50%; animation: orbit 8s linear infinite; }
        .loading-screen::after { width: 34rem; animation-duration: 13s; animation-direction: reverse; }
        .loader-content { position: relative; z-index: 1; display: flex; width: min(88vw, 510px); flex-direction: column; align-items: center; text-align: center; animation: rise .8s cubic-bezier(.2,.75,.25,1) both; }
        .logo-frame { position: relative; width: min(100%, 440px); aspect-ratio: 3 / 2; display: grid; place-items: center; }
        .logo-frame::before { content: ""; position: absolute; inset: 18%; border-radius: 50%; background: #16a9ff; filter: blur(68px); opacity: .23; animation: breathe 2.4s ease-in-out infinite; }
        .brand-logo { position: relative; width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 16px 38px rgba(0, 157, 255, .26)); animation: float 3s ease-in-out infinite; }
        .loading-copy { margin-top: 4px; }
        .loading-copy h1 { margin: 0; font-size: clamp(1.05rem, 3vw, 1.3rem); font-weight: 650; letter-spacing: .015em; }
        .loading-copy p { margin: 8px 0 0; color: #b7d9f2; font-size: .9rem; letter-spacing: .015em; }
        .progress-track { width: min(210px, 58vw); height: 4px; margin-top: 26px; overflow: hidden; border-radius: 9px; background: rgba(190, 229, 255, .19); }
        .progress-bar { width: 38%; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #16a9ff, #a7eaff); box-shadow: 0 0 14px rgba(69, 192, 255, .75); animation: progress 1.65s ease-in-out infinite; }
        .loading-label { margin-top: 12px; color: #8bb9d9; font-size: .72rem; font-weight: 600; letter-spacing: .18em; text-transform: uppercase; }
        .continue-link { margin-top: 20px; color: #b7d9f2; font-size: .78rem; text-decoration: underline; text-underline-offset: 3px; }
       @keyframes progress { 0% { transform: translateX(-110%); } 100% { transform: translateX(360%); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-7px); } }
        @keyframes breathe { 0%, 100% { opacity: .17; transform: scale(.92); } 50% { opacity: .3; transform: scale(1.08); } }
        @keyframes orbit { to { transform: rotate(360deg); } }
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        @media (max-width: 480px) { .loading-screen::before { width: 17rem; } .loading-screen::after { width: 25rem; } .logo-frame { width: min(100%, 370px); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; } }
    </style>
</head>
<body>
    <main class="loading-screen" role="status" aria-live="polite" aria-label="LaundryGo sedang menyiapkan layanan">
        <div class="loader-content">
            <div class="logo-frame">
                <img class="brand-logo" src="{{ asset('images/laundrygo-logo.png') }}" alt="Logo LaundryGo">
            </div>
            <div class="loading-copy">
                <h1>Perjalanan laundry jadi lebih mudah</h1>
                <p>Sedang menyiapkan layanan untukmu</p>
            </div>
            <div class="progress-track" aria-hidden="true"><div class="progress-bar"></div></div>
            <span class="loading-label">Mohon tunggu sebentar</span>
            <a class="continue-link" href="{{ route('login') }}">Lanjutkan ke aplikasi</a>
        </div>
    </main>
    <script>
        window.setTimeout(() => { window.location.href = @json(route('login')); }, 1600);
    </script>
</body>
</html>
