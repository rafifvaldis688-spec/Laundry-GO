<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#071a30">
    <title>@yield('title', 'LaundryGo')</title>
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #12263b; background: #f3f7fb; }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; scroll-padding-top: 76px; }
        body { margin: 0; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }
        .topbar { position: sticky; top: 0; z-index: 10; display: flex; align-items: center; justify-content: space-between; gap: 20px; padding: 12px clamp(18px, 4vw, 56px); color: #fff; background: #071a30f5; box-shadow: 0 4px 20px #071a3014; backdrop-filter: blur(12px); }
        .brand-lockup { display: flex; align-items: center; gap: 12px; font-weight: 800; letter-spacing: -.03em; }
        .brand-lockup img { width: 44px; height: 38px; border-radius: 8px; object-fit: cover; }
        .nav-user { display: flex; align-items: center; gap: 18px; color: #c7d8e8; font-size: .88rem; }
        .nav-user form { margin: 0; }
        .nav-user > a { color: #c7d8e8; }
        .nav-user button { padding: 8px 13px; border: 1px solid #3d5771; border-radius: 9px; color: #fff; background: transparent; cursor: pointer; font: inherit; }
        .mobile-menu-toggle, .mobile-bottom-nav { display:none; }
        .shell { width: min(1200px, calc(100% - 36px)); margin: 34px auto 70px; }
        .page-heading { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 16px; margin-bottom: 24px; }
        .eyebrow { margin: 0 0 6px; color: #1687c7; font-size: .76rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        h1 { margin: 0; color: #112b43; font-size: clamp(1.7rem, 4vw, 2.4rem); letter-spacing: -.05em; }
        .muted { color: #708398; }
        .grid { display: grid; gap: 18px; }
        .stats { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); margin: 22px 0; }
        .stat, .card { border: 1px solid #e0eaf2; border-radius: 16px; background: #fff; box-shadow: 0 8px 24px rgba(20, 50, 77, .035); }
        .stat { padding: 20px; }
        .stat span { display: block; color: #71869b; font-size: .83rem; }
        .stat strong { display: block; margin-top: 9px; color: #102c46; font-size: 1.55rem; letter-spacing: -.035em; }
        .card { padding: 22px; }
        .card h2 { margin: 0 0 16px; font-size: 1.12rem; letter-spacing: -.02em; }
        .section-grid { grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); margin: 20px 0; }
        .stack { display: grid; gap: 12px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .field { display: grid; gap: 7px; }
        .field.full { grid-column: 1 / -1; }
        label { color: #526a80; font-size: .82rem; font-weight: 650; }
        input, select, textarea { width: 100%; min-height: 43px; padding: 10px 12px; border: 1px solid #d7e3ec; border-radius: 9px; outline: none; color: #17334c; background: #fff; font: inherit; font-size: .9rem; }
        input:focus, select:focus, textarea:focus { border-color: #168cdf; box-shadow: 0 0 0 3px rgba(22, 140, 223, .11); }
        textarea { min-height: 76px; resize: vertical; }
        .btn { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; border: 0; border-radius: 9px; color: #fff; background: #087eca; cursor: pointer; font: inherit; font-size: .86rem; font-weight: 700; }
        .btn:hover { background: #066ba9; }
        .btn.secondary { border: 1px solid #d4e2ed; color: #24425c; background: #f6f9fc; }
        .btn.danger { color: #a52424; background: #fff1f0; }
        .btn.small { min-height: 32px; padding: 6px 10px; font-size: .78rem; }
        .notice { margin: 16px 0; padding: 12px 15px; border: 1px solid #b9e6ca; border-radius: 10px; color: #17663b; background: #effaf3; }
        .notice.error { border-color: #f3c1bc; color: #a22820; background: #fff5f4; }
        .notice { display:flex; align-items:center; justify-content:space-between; gap:14px; animation:notice-in .25s ease-out both; }
        .notice-message { display:flex; align-items:center; gap:10px; }
        .notice-dismiss { display:grid; width:30px; height:30px; flex:none; place-items:center; border:0; border-radius:8px; color:inherit; background:transparent; cursor:pointer; font:inherit; font-size:1.1rem; }
        .notice-dismiss:hover { background:#0000000b; }
        .notice.is-leaving { opacity:0; transform:translateY(-5px); transition:opacity .2s, transform .2s; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .86rem; }
        th, td { padding: 12px 11px; border-bottom: 1px solid #edf1f5; text-align: left; vertical-align: top; }
        th { color: #71869b; font-size: .74rem; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
        td form { margin: 0; }
        .inline-form { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; }
        .inline-form select, .inline-form input { width: auto; min-width: 110px; min-height: 34px; padding: 6px 8px; font-size: .78rem; }
        .badge { display: inline-flex; padding: 5px 9px; border-radius: 99px; color: #175b90; background: #e8f4fd; font-size: .72rem; font-weight: 750; white-space: nowrap; }
        .badge.green { color: #187042; background: #e9f8ef; }
        .badge.amber { color: #93610a; background: #fff5da; }
        .service-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; }
        .service-item { padding: 15px; border: 1px solid #e5edf3; border-radius: 12px; background: #fbfdff; }
        .service-item strong, .service-item span { display: block; }
        .service-item span { margin-top: 5px; color: #6b8195; font-size: .83rem; }
        details { min-width: 230px; }
        details summary { color: #087eca; cursor: pointer; font-size: .8rem; font-weight: 700; }
        details form { margin-top: 10px; }
        .empty { padding: 24px; color: #71869b; text-align: center; }
        .btn, .nav-user button, .admin-nav a, .hero-actions a { transition:transform .16s ease, background-color .16s ease, box-shadow .16s ease; }
        .btn:active, .nav-user button:active { transform:translateY(1px); }
        :focus-visible { outline:3px solid #21a8ef; outline-offset:3px; }
        @keyframes notice-in { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
        @media (max-width: 640px) {
            .topbar { position:sticky; align-items:center; gap:10px; padding:10px 14px; }
            .brand-lockup { gap:8px; font-size:.94rem; }
            .brand-lockup img { width:38px; height:34px; }
            .mobile-menu-toggle { display:grid; width:42px; height:42px; place-items:center; border:1px solid #ffffff35; border-radius:10px; color:#fff; background:transparent; cursor:pointer; }
            .mobile-menu-toggle svg { width:22px; height:22px; }
            .nav-user { position:absolute; top:calc(100% + 8px); right:14px; display:none; align-items:stretch; min-width:190px; gap:10px; padding:14px; border:1px solid #ffffff1c; border-radius:13px; color:#fff; background:#0b2945; box-shadow:0 14px 32px #071a3040; font-size:.8rem; }
            .nav-user.is-open { display:flex; }
            .nav-user form, .nav-user button, .nav-user > a { width:100%; }
            .nav-user > a { padding:6px 10px; border-radius:7px; color:#fff; }
            .nav-user > a:hover { background:#ffffff12; }
            .nav-user button { padding:6px 10px; font-size:.76rem; }
            .shell { width:min(100% - 24px,1200px); margin-top:16px; margin-bottom:100px; }
            .card { padding:16px; border-radius:13px; }
            .form-grid { grid-template-columns:1fr; }
            .field.full { grid-column:auto; }
            .stats { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
            .stat { padding:15px; }
            .stat strong { font-size:1.25rem; }
            .table-wrap { margin-inline:-5px; padding:0 5px 5px; overscroll-behavior-x:contain; scrollbar-color:#c6d4df transparent; scrollbar-width:thin; }
            table { min-width:650px; }
            details { min-width:0; }
            .btn { min-height:43px; }
            .mobile-bottom-nav { position:fixed; right:0; bottom:0; left:0; z-index:12; display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); padding:8px 8px calc(8px + env(safe-area-inset-bottom)); border-top:1px solid #dfe8ef; background:#ffffffed; box-shadow:0 -6px 24px #14324d10; backdrop-filter:blur(14px); }
            .mobile-bottom-nav a { display:grid; justify-items:center; gap:4px; padding:5px 2px; border-radius:9px; color:#8996a3; font-size:.66rem; font-weight:650; text-align:center; transition:color .18s ease, background-color .18s ease; -webkit-tap-highlight-color:transparent; }
            .mobile-bottom-nav a:active, .mobile-bottom-nav a[aria-current="location"] { color:#087eca; background:#eaf5fc; }
            .mobile-bottom-nav svg { width:21px; height:21px; stroke:currentColor; fill:none; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        }
        @media (prefers-reduced-motion:reduce) { *,*::before,*::after { scroll-behavior:auto!important; animation-duration:.01ms!important; animation-iteration-count:1!important; transition-duration:.01ms!important; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a href="{{ route(auth()->user()->role.'.dashboard') }}" class="brand-lockup">
            <img src="{{ asset('images/laundrygo-logo.png') }}" alt="">
            <span>LaundryGo</span>
        </a>
        <div class="nav-user" id="account-menu">
            <span>{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
            <a href="{{ route('account.settings') }}">Pengaturan akun</a>
            <form method="POST" action="{{ route('logout') }}">@csrf <button type="submit">Logout</button></form>
        </div>
        <button class="mobile-menu-toggle" type="button" aria-label="Buka menu akun" aria-expanded="false" aria-controls="account-menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </header>
    <main class="shell">
        @if (session('success')) <div class="notice" role="status"><span class="notice-message"><strong>✓</strong>{{ session('success') }}</span><button class="notice-dismiss" type="button" aria-label="Tutup notifikasi">×</button></div> @endif
        @if ($errors->any()) <div class="notice error" role="alert"><span class="notice-message"><strong>!</strong>{{ $errors->first() }}</span><button class="notice-dismiss" type="button" aria-label="Tutup notifikasi">×</button></div> @endif
        @yield('content')
    </main>
    @php($mobileLinks = auth()->user()->role === 'pelanggan'
        ? [['overview','Beranda','M4 10.5 12 4l8 6.5V20h-6v-6h-4v6H4z'],['new-order','Pesan','M12 5v14M5 12h14'],['history','Riwayat','M4 5h16v14H4z M8 9h8M8 13h8'],['profile','Akun','M20 21a8 8 0 0 0-16 0 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8']]
        : [['overview','Beranda','M4 10.5 12 4l8 6.5V20h-6v-6h-4v6H4z'],['new-order','Catat','M12 5v14M5 12h14'],['orders','Pesanan','M4 5h16v14H4z M8 9h8M8 13h8'],['customers','Pelanggan','M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M10 11a4 4 0 1 0 0-8 M20 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75']])
    @if (in_array(auth()->user()->role, ['pelanggan', 'kasir']))
    <nav class="mobile-bottom-nav" aria-label="Navigasi utama">
        @foreach ($mobileLinks as [$target, $label, $path])
            <a href="#{{ $target }}" @if ($loop->first) aria-current="location" @endif><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg><span>{{ $label }}</span></a>
        @endforeach
    </nav>
    @endif
    <script>
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const userMenu = document.querySelector('.nav-user');
        menuToggle?.addEventListener('click', () => {
            const open = userMenu.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(open));
        });
        document.addEventListener('click', (event) => {
            if (!event.target.closest('.topbar')) {
                userMenu?.classList.remove('is-open');
                menuToggle?.setAttribute('aria-expanded', 'false');
            }
        });
        document.querySelectorAll('.notice').forEach((notice) => {
            const dismiss = () => { notice.classList.add('is-leaving'); window.setTimeout(() => notice.remove(), 220); };
            notice.querySelector('.notice-dismiss')?.addEventListener('click', dismiss);
            if (!notice.classList.contains('error')) window.setTimeout(dismiss, 6000);
        });
        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('submit', () => {
                if (!form.checkValidity()) return;
                const button = form.querySelector('button[type="submit"]');
                if (!button || button.dataset.busy === 'true') return;
                button.dataset.busy = 'true';
                button.dataset.originalLabel = button.textContent.trim();
                button.textContent = button.dataset.loadingLabel || 'Memproses…';
                button.setAttribute('aria-busy', 'true');
                button.disabled = true;
                window.setTimeout(() => {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                    button.textContent = button.dataset.originalLabel;
                    button.dataset.busy = 'false';
                }, 10000);
            });
        });
    </script>
</body>
</html>
