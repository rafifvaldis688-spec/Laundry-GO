@extends('layouts.app')

@section('title', 'Dashboard Admin · LaundryGo')

@section('content')
<style>
    .admin-hero { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: clamp(24px,4vw,38px); border-radius: 22px; color: #fff; background: linear-gradient(115deg,#092846 0%,#07548a 68%,#087fbd 100%); }
    .admin-hero::after { content:""; position:absolute; width:300px; height:300px; right:-80px; top:-160px; border:1px solid #ffffff22; border-radius:50%; box-shadow:0 0 0 35px #ffffff0b,0 0 0 70px #ffffff08; }
    .admin-hero h1 { color:#fff; }
    .admin-hero .eyebrow { color:#8bd6ff; }
    .admin-hero p:last-child { margin-bottom:0; color:#d1e7f6; }
    .hero-actions { position:relative; z-index:1; display:flex; flex-wrap:wrap; gap:9px; }
    .hero-actions a { padding:10px 14px; border:1px solid #ffffff45; border-radius:10px; color:#fff; background:#ffffff12; font-size:.82rem; font-weight:700; }
    .hero-actions a:hover { background:#ffffff25; }
    .admin-nav { position:sticky; top:64px; z-index:4; display:flex; gap:8px; overflow-x:auto; margin:18px 0; padding:10px; border:1px solid #e0eaf2; border-radius:13px; background:#ffffffed; backdrop-filter:blur(12px); scrollbar-width:thin; }
    .admin-nav a { flex:none; padding:9px 13px; border-radius:8px; color:#526a80; font-size:.82rem; font-weight:700; }
    .admin-nav a:hover { color:#087eca; background:#eaf5fc; }
    .admin-nav a[aria-current="location"] { color:#087eca; background:#eaf5fc; box-shadow:inset 0 0 0 1px #cfe7f6; }
    .admin-stats { grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); }
    .admin-stat { position:relative; overflow:hidden; min-height:138px; padding:20px; border:1px solid #e3ebf2; border-radius:16px; background:#fff; box-shadow:0 8px 24px #14324d08; }
    .admin-stat { transition:transform .2s ease, box-shadow .2s ease; }
    .admin-stat:hover { transform:translateY(-3px); box-shadow:0 14px 28px #14324d12; }
    .admin-stat::after { content:""; position:absolute; width:84px; height:84px; right:-24px; top:-26px; border-radius:50%; background:var(--accent,#e8f4fd); opacity:.8; }
    .admin-stat-label { position:relative; z-index:1; display:flex; align-items:center; gap:9px; color:#708398; font-size:.81rem; font-weight:650; }
    .admin-stat-icon { display:grid; width:30px; height:30px; place-items:center; border-radius:9px; color:var(--icon,#087eca); background:var(--accent,#e8f4fd); font-size:.8rem; }
    .admin-stat strong { position:relative; z-index:1; display:block; margin-top:15px; color:#102c46; font-size:1.55rem; letter-spacing:-.04em; }
    .admin-stat small { position:relative; z-index:1; display:block; margin-top:4px; color:#8193a5; font-size:.75rem; }
    .admin-section { scroll-margin-top:136px; margin-top:22px; }
    .section-title { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; margin-bottom:18px; }
    .section-title h2 { margin:0; color:#142e47; font-size:1.12rem; }
    .section-title p { margin:5px 0 0; color:#7a8da0; font-size:.82rem; }
    .chart-card { padding:22px; }
    .chart { display:grid; grid-template-columns:repeat(7,minmax(22px,1fr)); align-items:end; gap:clamp(8px,2vw,22px); height:175px; padding:15px 4px 0; border-bottom:1px solid #e9eff4; }
    .chart-column { display:flex; height:100%; flex-direction:column; align-items:center; justify-content:flex-end; gap:8px; }
    .chart-value { max-width:100%; overflow:hidden; color:#71869b; font-size:.65rem; text-overflow:ellipsis; white-space:nowrap; }
    .chart-bar-wrap { display:flex; width:min(100%,54px); height:122px; align-items:flex-end; }
    .chart-bar { width:100%; min-height:4px; border-radius:8px 8px 3px 3px; background:linear-gradient(180deg,#27b6ee,#087eca); box-shadow:0 5px 14px #087eca26; transition:height .3s; }
    .chart-label { padding:9px 0 0; color:#71869b; font-size:.72rem; }
    .toolbar { display:flex; flex-wrap:wrap; align-items:center; gap:9px; }
    .toolbar input { width:min(260px,100%); }
    .role-chip { display:inline-flex; padding:5px 9px; border-radius:999px; color:#175b90; background:#e8f4fd; font-size:.72rem; font-weight:750; }
    .role-chip.admin { color:#6941a5; background:#f2ecff; }
    .role-chip.kasir { color:#98640a; background:#fff4d8; }
    .admin-table td { min-width:90px; }
    .admin-table td:last-child { min-width:130px; }
    .action-cell { display:flex; flex-wrap:wrap; align-items:center; gap:7px; }
    .compact-details { min-width:0; }
    .compact-details summary { white-space:nowrap; }
    .service-card-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:12px; }
    .service-admin-card { padding:17px; border:1px solid #e2ebf2; border-radius:13px; background:linear-gradient(145deg,#fff,#f9fcff); }
    .service-admin-card h3 { margin:0 0 7px; color:#17344e; font-size:.96rem; }
    .service-price { color:#087eca; font-size:1.25rem; font-weight:800; letter-spacing:-.03em; }
    .service-meta { margin-top:4px; color:#7b8da0; font-size:.78rem; }
    .service-admin-card details { margin-top:14px; }
    .service-admin-card details form { margin-top:12px; }
    @media(max-width:680px){.admin-nav{top:54px}.admin-section{scroll-margin-top:116px}.admin-hero{align-items:flex-start;flex-direction:column}.hero-actions{width:100%}.admin-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.chart{gap:6px}.chart-value{font-size:.58rem}}
    @media(max-width:420px){.admin-stats{grid-template-columns:1fr 1fr}.admin-stat{padding:15px}.admin-stat strong{font-size:1.25rem}.admin-stat-label{font-size:.73rem}.chart-card{padding:15px}}
    @media print {
        @page { size:A4 landscape; margin:12mm; }
        .topbar,.notice,.admin-hero,.admin-nav,.admin-section:not(#reports),.chart-card,.mobile-bottom-nav { display:none !important; }
        .shell { width:100%; margin:0; }
        #reports { display:block !important; margin:0; padding:0; border:0; box-shadow:none; }
        #reports .toolbar { display:none; }
        #reports .table-wrap { overflow:visible; }
        #reports .admin-table { min-width:0; width:100%; font-size:9pt; }
        #reports .admin-table tr[hidden] { display:none !important; }
    }
</style>

<section class="admin-hero">
    <div>
        <p class="eyebrow">PANEL ADMINISTRATOR</p>
        <h1>Dashboard LaundryGo</h1>
        <p>Pantau operasional, kelola tim, dan atur layanan dari satu tempat.</p>
    </div>
    <div class="hero-actions">
        <a href="#users">+ Pengguna</a>
        <a href="#services">+ Layanan</a>
        <a href="#reports">Lihat laporan ↓</a>
    </div>
</section>

<nav class="admin-nav" aria-label="Navigasi dashboard admin">
    <a href="#overview">Ringkasan</a><a href="#users">Pengguna</a><a href="#services">Layanan & harga</a><a href="#reports">Laporan</a>
</nav>

<section id="overview" class="admin-section">
    <div class="grid admin-stats">
        <article class="admin-stat" style="--accent:#e7f4ff;--icon:#147dbc"><div class="admin-stat-label"><span class="admin-stat-icon">US</span>Pengguna terdaftar</div><strong>{{ $users->count() }}</strong><small>{{ $customerCount }} pelanggan · {{ $cashierCount }} kasir</small></article>
        <article class="admin-stat" style="--accent:#fff3d9;--icon:#b47b13"><div class="admin-stat-label"><span class="admin-stat-icon">PS</span>Pesanan aktif</div><strong>{{ $activeOrderCount }}</strong><small>{{ $pendingOrderCount }} pesanan menunggu diproses</small></article>
        <article class="admin-stat" style="--accent:#e8f8ef;--icon:#258457"><div class="admin-stat-label"><span class="admin-stat-icon">RP</span>Pemasukan bulan ini</div><strong>Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</strong><small>Total diterima bulan {{ now()->translatedFormat('F Y') }}</small></article>
        <article class="admin-stat" style="--accent:#f1ecff;--icon:#7452bd"><div class="admin-stat-label"><span class="admin-stat-icon">LY</span>Layanan tersedia</div><strong>{{ $services->count() }}</strong><small>{{ $orders->count() }} transaksi tercatat</small></article>
    </div>
</section>

<section class="card chart-card admin-section">
    <div class="section-title"><div><h2>Pemasukan 7 hari terakhir</h2><p>Ringkasan pembayaran yang sudah diterima.</p></div><span class="badge green">7 hari</span></div>
    @php($maxWeeklyRevenue = max(1, (float) $week->max('revenue')))
    <div class="chart" role="img" aria-label="Grafik pemasukan tujuh hari terakhir">
        @foreach ($week as $day)
            @php($barHeight = $day['revenue'] > 0 ? max(7, ($day['revenue'] / $maxWeeklyRevenue) * 100) : 3)
            <div class="chart-column" title="{{ $day['date'] }} · Rp {{ number_format($day['revenue'], 0, ',', '.') }}">
                <span class="chart-value">{{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000, 0, ',', '.').'k' : '—' }}</span>
                <div class="chart-bar-wrap"><div class="chart-bar" style="height:{{ $barHeight }}%"></div></div>
                <span class="chart-label">{{ $day['label'] }}</span>
            </div>
        @endforeach
    </div>
</section>

<section id="users" class="admin-section card">
    <div class="section-title"><div><h2>Kelola pengguna</h2><p>Tambahkan akun dan atur akses admin, kasir, atau pelanggan.</p></div></div>
    <details style="margin-bottom:18px"><summary class="btn">+ Tambah pengguna</summary>
        <form class="form-grid" method="POST" action="{{ route('admin.users.store') }}" style="margin-top:14px">
            @csrf
            <div class="field"><label for="new-user-name">Nama</label><input id="new-user-name" name="name" value="{{ old('name') }}" required></div>
            <div class="field"><label for="new-user-email">Email</label><input id="new-user-email" type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="field"><label for="new-user-phone">Nomor HP</label><input id="new-user-phone" name="no_hp" value="{{ old('no_hp') }}"></div>
            <div class="field"><label for="new-user-role">Peran</label><select id="new-user-role" name="role"><option value="pelanggan">Pelanggan</option><option value="kasir">Kasir</option><option value="admin">Admin</option></select></div>
            <div class="field"><label for="new-user-password">Kata sandi sementara</label><input id="new-user-password" type="password" name="password" minlength="8" required></div>
            <div class="field" style="align-self:end"><button class="btn" type="submit">Simpan pengguna</button></div>
        </form>
    </details>
    <div class="toolbar" style="margin-bottom:12px"><input type="search" id="user-search" placeholder="Cari nama, email, atau peran…" aria-label="Cari pengguna"><span class="muted" id="user-result-count" aria-live="polite" style="font-size:.8rem">{{ $users->count() }} akun</span></div>
    <div class="table-wrap"><table class="admin-table" id="users-table"><thead><tr><th>Nama & email</th><th>Kontak</th><th>Peran</th><th>Kelola</th></tr></thead><tbody>
        @forelse ($users as $user)
            <tr data-search="{{ strtolower($user->name.' '.$user->email.' '.$user->role) }}">
                <td><strong>{{ $user->name }}</strong><br><span class="muted">{{ $user->email }}</span></td><td>{{ $user->no_hp ?: '—' }}</td>
                <td><span class="role-chip {{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                <td><div class="action-cell">
                    <details class="compact-details"><summary>Edit akun</summary><form class="stack" method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT')
                        <div class="field"><label>Nama</label><input name="name" value="{{ $user->name }}" required></div><div class="field"><label>Email</label><input type="email" name="email" value="{{ $user->email }}" required></div><div class="field"><label>Nomor HP</label><input name="no_hp" value="{{ $user->no_hp }}"></div>
                        <div class="field"><label>Peran</label><select name="role"><option value="pelanggan" @selected($user->role === 'pelanggan')>Pelanggan</option><option value="kasir" @selected($user->role === 'kasir')>Kasir</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select></div><div class="field"><label>Kata sandi baru (opsional)</label><input type="password" name="password" minlength="8"></div><button class="btn small" type="submit">Simpan perubahan</button>
                    </form></details>
                    @if ($user->id !== auth()->id())<form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="btn danger small" type="submit">Hapus</button></form>@endif
                </div></td>
            </tr>
        @empty<tr><td colspan="4" class="empty">Belum ada pengguna.</td></tr>@endforelse
    </tbody></table></div>
</section>

<section id="services" class="admin-section card">
    <div class="section-title"><div><h2>Layanan & harga</h2><p>Atur harga per kilogram dan estimasi penyelesaian.</p></div></div>
    <details style="margin-bottom:18px"><summary class="btn">+ Tambah layanan</summary>
        <form class="form-grid" method="POST" action="{{ route('admin.services.store') }}" style="margin-top:14px">@csrf
            <div class="field"><label for="service-name">Nama layanan</label><input id="service-name" name="nama_layanan" placeholder="Contoh: Cuci Setrika" required></div><div class="field"><label for="service-price">Harga per kg (Rp)</label><input id="service-price" type="number" name="harga_per_kg" min="0" step="500" required></div><div class="field"><label for="service-days">Estimasi (hari)</label><input id="service-days" type="number" name="estimasi_hari" min="1" max="60" value="2" required></div><div class="field" style="align-self:end"><button class="btn" type="submit">Simpan layanan</button></div>
        </form>
    </details>
    <div class="service-card-grid">
        @forelse ($services as $service)
            <article class="service-admin-card"><h3>{{ $service->nama_layanan }}</h3><div class="service-price">Rp {{ number_format($service->harga_per_kg, 0, ',', '.') }}<span style="font-size:.75rem;font-weight:600;color:#74899d"> / kg</span></div><div class="service-meta">Estimasi {{ $service->estimasi_hari }} hari</div>
                <details class="compact-details"><summary>Edit layanan</summary><form class="stack" method="POST" action="{{ route('admin.services.update', $service) }}">@csrf @method('PUT')<div class="field"><label>Nama layanan</label><input name="nama_layanan" value="{{ $service->nama_layanan }}" required></div><div class="field"><label>Harga per kg (Rp)</label><input type="number" name="harga_per_kg" value="{{ $service->harga_per_kg }}" min="0" step="500" required></div><div class="field"><label>Estimasi hari</label><input type="number" name="estimasi_hari" value="{{ $service->estimasi_hari }}" min="1" max="60" required></div><button class="btn small" type="submit">Simpan perubahan</button></form><form method="POST" action="{{ route('admin.services.delete', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')<button class="btn danger small" type="submit">Hapus layanan</button></form></details>
            </article>
        @empty<div class="empty">Belum ada layanan. Tambahkan layanan pertama.</div>@endforelse
    </div>
</section>

<section id="reports" class="admin-section card">
    <div class="section-title"><div><h2>Laporan pesanan & pembayaran</h2><p>Ringkasan status operasional dan pemasukan setiap transaksi.</p></div><button class="btn" type="button" onclick="window.print()">Cetak laporan</button></div>
    <div class="toolbar" style="margin-bottom:12px"><input type="search" id="report-search" placeholder="Cari nomor atau nama pelanggan…" aria-label="Cari laporan"><select id="status-filter" aria-label="Filter status"><option value="">Semua status</option><option value="menunggu">Menunggu</option><option value="dicuci">Dicuci</option><option value="disetrika">Disetrika</option><option value="siap diambil">Siap diambil</option><option value="selesai">Selesai</option><option value="diambil">Diambil</option></select><span class="muted" id="report-result-count" aria-live="polite" style="font-size:.8rem">{{ $orders->count() }} transaksi</span></div>
    <div class="table-wrap"><table class="admin-table" id="reports-table"><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Layanan</th><th>Total biaya</th><th>Dibayar</th><th>Status</th></tr></thead><tbody>
        @forelse ($orders as $order)
            @php($paid = $order->pembayarans->whereIn('status_bayar', ['lunas','dibayar_sebagian'])->sum('jumlah_bayar'))
            <tr data-search="{{ strtolower('#'.$order->id.' '.$order->pelanggan->user->name) }}" data-status="{{ str_replace('_',' ',$order->status) }}"><td><strong>#{{ $order->id }}</strong></td><td>{{ $order->pelanggan->user->name }}</td><td>{{ $order->tanggal_pesanan->format('d M Y') }}</td><td>{{ $order->layanan?->nama_layanan ?? $order->detailPesanans->map(fn($d) => $d->layanan->nama_layanan)->join(', ') }}</td><td>{{ $order->berat !== null ? 'Rp '.number_format($order->total_harga, 0, ',', '.') : 'Menunggu ditimbang' }}</td><td>Rp {{ number_format($paid, 0, ',', '.') }}</td><td><span class="badge {{ in_array($order->status,['selesai','diambil'])?'green':'amber' }}">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span></td></tr>
        @empty<tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr>@endforelse
    </tbody></table></div>
</section>

<script>
    const filterRows = (tableId, searchId, statusId = null) => {
        const query = document.getElementById(searchId)?.value.trim().toLocaleLowerCase('id') ?? '';
        const status = statusId ? document.getElementById(statusId)?.value ?? '' : '';
        const rows = [...document.querySelectorAll(`#${tableId} tbody tr[data-search]`)];
        let visible = 0;
        rows.forEach((row) => {
            const matchesSearch = row.dataset.search.includes(query);
            const matchesStatus = !status || row.dataset.status === status;
            row.hidden = !(matchesSearch && matchesStatus);
            if (!row.hidden) visible++;
        });
        const count = document.getElementById(tableId === 'users-table' ? 'user-result-count' : 'report-result-count');
        if (count) count.textContent = tableId === 'users-table' ? `${visible} akun` : `${visible} transaksi`;
    };
    document.getElementById('user-search')?.addEventListener('input', () => filterRows('users-table', 'user-search'));
    document.getElementById('report-search')?.addEventListener('input', () => filterRows('reports-table', 'report-search', 'status-filter'));
    document.getElementById('status-filter')?.addEventListener('change', () => filterRows('reports-table', 'report-search', 'status-filter'));

    const adminSections = [...document.querySelectorAll('.admin-section[id]')];
    const adminLinks = [...document.querySelectorAll('.admin-nav a[href^="#"]')];
    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                adminLinks.forEach((link) => {
                    if (link.hash === `#${entry.target.id}`) link.setAttribute('aria-current', 'location');
                    else link.removeAttribute('aria-current');
                });
            });
        }, { rootMargin: '-20% 0px -68% 0px' });
        adminSections.forEach((section) => sectionObserver.observe(section));
    }
</script>
@endsection
