@extends('layouts.app')

@section('title', 'Dashboard Pelanggan · LaundryGo')

@section('content')
<style>
    .customer-hero { position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between; gap:22px; padding:clamp(24px,4vw,38px); border-radius:22px; color:#fff; background:linear-gradient(115deg,#092846 0%,#07548a 66%,#10a1cf 100%); }
    .customer-hero::after { content:""; position:absolute; width:270px; height:270px; right:-65px; top:-175px; border:1px solid #ffffff30; border-radius:50%; box-shadow:0 0 0 36px #ffffff0b,0 0 0 72px #ffffff08; }
    .customer-hero h1 { color:#fff; }
    .customer-hero .eyebrow { color:#8de1ff; }
    .customer-hero p:last-child { margin-bottom:0; color:#d1e7f6; }
    .customer-hero-cta { position:relative; z-index:1; display:inline-flex; align-items:center; justify-content:center; padding:11px 15px; border:1px solid #ffffff45; border-radius:10px; color:#fff; background:#ffffff12; font-size:.84rem; font-weight:750; }
    .customer-hero-cta:hover { background:#ffffff25; }
    .customer-nav { position:sticky; top:64px; z-index:4; display:flex; gap:7px; overflow-x:auto; margin:18px 0; padding:9px; border:1px solid #e0eaf2; border-radius:13px; background:#ffffffed; backdrop-filter:blur(12px); scrollbar-width:thin; }
    .customer-nav a { flex:none; padding:9px 13px; border-radius:8px; color:#526a80; font-size:.82rem; font-weight:700; }
    .customer-nav a:hover,.customer-nav a[aria-current="location"] { color:#087eca; background:#eaf5fc; }
    .customer-section { scroll-margin-top:135px; margin-top:22px; }
    .customer-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
    .customer-stat { position:relative; overflow:hidden; min-height:128px; padding:19px; border:1px solid #e2eaf1; border-radius:16px; background:#fff; box-shadow:0 8px 24px #14324d08; transition:transform .18s,box-shadow .18s; }
    .customer-stat:hover { transform:translateY(-3px); box-shadow:0 14px 28px #14324d12; }
    .customer-stat span { color:#708398; font-size:.8rem; font-weight:650; }
    .customer-stat strong { display:block; margin-top:13px; color:#102c46; font-size:1.45rem; letter-spacing:-.04em; }
    .customer-stat small { display:block; margin-top:4px; color:#8293a3; font-size:.74rem; }
    .customer-grid { display:grid; grid-template-columns:minmax(0,1.1fr) minmax(280px,.9fr); gap:16px; }
    .customer-card { padding:22px; border:1px solid #e0eaf2; border-radius:16px; background:#fff; box-shadow:0 8px 24px #14324d08; }
    .customer-card h2 { margin:0; color:#142e47; font-size:1.1rem; }
    .customer-intro { margin:5px 0 18px; color:#7a8da0; font-size:.83rem; }
    .customer-form { display:grid; gap:12px; }
    .customer-form .field { display:grid; gap:7px; }
    .estimate { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:12px 14px; border:1px solid #cfe9f6; border-radius:11px; color:#436b85; background:#f0f9fe; font-size:.84rem; }
    .estimate strong { color:#087eca; font-size:1rem; white-space:nowrap; }
    .service-cards { display:grid; gap:10px; }
    .service-card { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:14px; border:1px solid #e5edf3; border-radius:12px; background:linear-gradient(145deg,#fff,#f9fcff); transition:transform .16s,border-color .16s; }
    .service-card:hover { transform:translateY(-2px); border-color:#c8dfed; }
    .service-card strong { display:block; color:#17344e; font-size:.88rem; }
    .service-card small { display:block; margin-top:4px; color:#8293a3; font-size:.75rem; }
    .service-cost { color:#087eca; font-size:.88rem; font-weight:800; white-space:nowrap; }
    .customer-toolbar { display:flex; flex-wrap:wrap; align-items:center; gap:9px; margin:15px 0; }
    .customer-toolbar input { width:min(300px,100%); }
    .order-list { display:grid; gap:13px; }
    .customer-order { overflow:hidden; border:1px solid #e2eaf1; border-radius:15px; background:#fff; transition:border-color .18s,box-shadow .18s; }
    .customer-order:hover { border-color:#c8dfed; box-shadow:0 10px 24px #14324d0b; }
    .customer-order[hidden] { display:none; }
    .customer-order-head { display:flex; align-items:flex-start; justify-content:space-between; gap:14px; padding:17px 18px; background:linear-gradient(100deg,#fbfdff,#f6fbfe); }
    .customer-order-id { color:#183752; font-size:.96rem; font-weight:800; }
    .customer-order-date { margin-top:4px; color:#8494a4; font-size:.76rem; }
    .customer-order-info { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; padding:15px 18px; }
    .info-label { display:block; margin-bottom:5px; color:#8696a5; font-size:.68rem; font-weight:750; letter-spacing:.08em; text-transform:uppercase; }
    .info-value { color:#29455e; font-size:.83rem; font-weight:700; }
    .info-value.price { color:#087eca; font-size:.93rem; }
    .tracking { padding:16px 18px 18px; border-top:1px solid #edf1f5; }
    .tracking-title { margin:0 0 14px; color:#61778b; font-size:.74rem; font-weight:750; letter-spacing:.08em; text-transform:uppercase; }
    .tracking-steps { display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); }
    .tracking-step { position:relative; display:grid; justify-items:center; gap:7px; color:#91a0ad; text-align:center; }
    .tracking-step:not(:last-child)::after { content:""; position:absolute; top:10px; left:calc(50% + 12px); width:calc(100% - 24px); height:2px; background:#e5edf3; }
    .tracking-step.is-done:not(:last-child)::after { background:#4bbf87; }
    .step-dot { position:relative; z-index:1; display:grid; width:21px; height:21px; place-items:center; border:2px solid #dce6ed; border-radius:50%; color:#fff; background:#fff; font-size:.65rem; }
    .tracking-step.is-done .step-dot { border-color:#3db47b; background:#3db47b; }
    .tracking-step.is-current { color:#087eca; font-weight:750; }
    .tracking-step.is-current .step-dot { border-color:#087eca; background:#087eca; box-shadow:0 0 0 4px #e2f4fd; }
    .step-label { max-width:74px; font-size:.66rem; line-height:1.3; }
    .order-footer { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; padding:12px 18px; border-top:1px solid #edf1f5; color:#6e8295; background:#fcfdff; font-size:.78rem; }
    .bill-status { display:inline-flex; padding:5px 9px; border-radius:999px; color:#93610a; background:#fff5da; font-size:.72rem; font-weight:750; }
    .bill-status.is-paid { color:#187042; background:#e9f8ef; }
    .customer-profile { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .customer-profile .field { display:grid; gap:7px; }
    .customer-profile .full { grid-column:1/-1; }
    .profile-meta { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:15px; }
    .profile-meta span { padding:7px 10px; border:1px solid #e5edf3; border-radius:8px; color:#63798e; background:#f9fbfd; font-size:.76rem; }
    @media(max-width:850px){.customer-grid{grid-template-columns:1fr}.customer-order-info{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:640px){.customer-nav{display:none}.customer-section{scroll-margin-top:78px}.customer-hero{align-items:flex-start;flex-direction:column;padding:24px;border-radius:18px}.customer-hero-cta{width:100%}.customer-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.customer-stat{min-height:112px;padding:14px}.customer-stat strong{font-size:1.14rem}.customer-stat span{font-size:.72rem}.customer-card{padding:16px}.customer-toolbar input{width:100%}.customer-order-head{padding:14px}.customer-order-info{padding:13px 14px}.tracking{padding:14px}.tracking-steps{gap:2px}.step-label{font-size:.58rem}.order-footer{padding:11px 14px}}
    @media(max-width:390px){.customer-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}.customer-stat{min-height:96px;padding:11px}.customer-stat strong{margin-top:7px;font-size:1rem}.customer-order-info{gap:10px}.tracking-step:not(:last-child)::after{left:calc(50% + 10px);width:calc(100% - 20px)}.step-dot{width:18px;height:18px}.tracking-step:not(:last-child)::after{top:8px}}
    @media(prefers-reduced-motion:reduce){.customer-stat,.customer-order,.service-card{transition:none}}
</style>

<section class="customer-hero">
    <div><p class="eyebrow">AREA PELANGGAN</p><h1>Halo, {{ auth()->user()->name }}</h1><p>Pesan laundry, cek tagihan, dan pantau proses cucianmu.</p></div>
    <a class="customer-hero-cta" href="#new-order">Buat pesanan baru ↓</a>
</section>

<nav class="customer-nav" aria-label="Navigasi dashboard pelanggan">
    <a href="#overview">Ringkasan</a><a href="#new-order">Pesan layanan</a><a href="#history">Riwayat & tracking</a><a href="#profile">Profil saya</a>
</nav>

<section id="overview" class="customer-section">
    <div class="customer-stats">
        <article class="customer-stat"><span>Total pesanan</span><strong>{{ $totalOrders }}</strong><small>Semua pesanan LaundryGo</small></article>
        <article class="customer-stat"><span>Dalam proses</span><strong>{{ $activeOrders }}</strong><small>Cucian yang belum selesai</small></article>
        <article class="customer-stat"><span>Sisa tagihan</span><strong>Rp {{ number_format($unpaidTotal,0,',','.') }}</strong><small>Akumulasi tagihan belum lunas</small></article>
    </div>
</section>

<div class="customer-grid customer-section">
    <section id="new-order" class="customer-card">
        <h2>Buat pesanan</h2><p class="customer-intro">Pilih layanan. Kasir akan menimbang cucian saat diterima dan memperbarui total biaya.</p>
        @if ($services->isEmpty())
            <div class="no-orders">Belum ada layanan tersedia. Silakan hubungi admin.</div>
        @else
            <form class="customer-form" method="POST" action="{{ route('pelanggan.orders.store') }}">
                @csrf
                <div class="field"><label for="service">Layanan</label><select id="service" name="layanan_id" required>@foreach ($services as $service)<option value="{{ $service->id }}" data-price="{{ $service->harga_per_kg }}" @selected(old('layanan_id') == $service->id)>{{ $service->nama_layanan }} · Rp {{ number_format($service->harga_per_kg,0,',','.') }}/kg · {{ $service->estimasi_hari }} hari</option>@endforeach</select></div>
                <div class="field"><label for="payment-method">Metode pembayaran</label><select id="payment-method" name="metode_bayar" required><option value="tunai" @selected(old('metode_bayar', 'tunai') === 'tunai')>Tunai</option><option value="transfer" @selected(old('metode_bayar') === 'transfer')>Transfer</option><option value="qris" @selected(old('metode_bayar') === 'qris')>QRIS</option></select></div>
                <div class="estimate"><span>Berat dan total final ditentukan setelah cucian ditimbang kasir.</span></div>
                <button class="btn" type="submit">Ajukan pesanan</button>
            </form>
        @endif
    </section>

    <section class="customer-card">
        <h2>Layanan tersedia</h2><p class="customer-intro">Pilih layanan sesuai kebutuhanmu.</p>
        <div class="service-cards">
            @forelse ($services as $service)
                <article class="service-card"><div><strong>{{ $service->nama_layanan }}</strong><small>Estimasi {{ $service->estimasi_hari }} hari</small></div><span class="service-cost">Rp {{ number_format($service->harga_per_kg,0,',','.') }}/kg</span></article>
            @empty<div class="no-orders">Layanan belum tersedia.</div>@endforelse
        </div>
    </section>
</div>

<section id="history" class="customer-card customer-section">
    <h2>Riwayat, tagihan & tracking</h2><p class="customer-intro">Lihat status cucian dan sisa tagihan untuk setiap pesanan.</p>
    <div class="customer-toolbar"><input id="order-search" type="search" placeholder="Cari nomor pesanan atau layanan…" aria-label="Cari riwayat pesanan"><span id="order-count" class="muted" aria-live="polite" style="font-size:.8rem">{{ $orders->count() }} pesanan</span></div>
    @php($trackingStages = ['menunggu_timbang' => 'Menunggu ditimbang', 'menunggu' => 'Pesanan diterima', 'dicuci' => 'Dicuci', 'disetrika' => 'Disetrika', 'siap_diambil' => 'Siap diambil', 'selesai' => 'Selesai', 'diambil' => 'Diambil'])
    <div id="customer-orders" class="order-list">
        @forelse ($orders as $order)
            @php($paid = (float) $order->pembayarans->whereIn('status_bayar',['lunas','dibayar_sebagian'])->sum('jumlah_bayar'))
            @php($remaining = max(0, (float)$order->total_harga - $paid))
            @php($currentStage = array_search($order->status, array_keys($trackingStages), true))
            @php($currentStage = $currentStage === false ? 0 : $currentStage)
            <article class="customer-order" data-search="{{ strtolower('#'.$order->id.' '.($order->layanan?->nama_layanan ?? $order->detailPesanans->map(fn($detail) => $detail->layanan->nama_layanan)->join(' '))) }}">
                <header class="customer-order-head"><div><div class="customer-order-id">Pesanan #{{ $order->id }}</div><div class="customer-order-date">{{ $order->tanggal_pesanan->format('d M Y') }}</div></div><span class="badge {{ in_array($order->status,['selesai','diambil'])?'green':'amber' }}">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span></header>
                <div class="customer-order-info">
                    <div><span class="info-label">Layanan</span><span class="info-value">{{ $order->layanan?->nama_layanan ?? $order->detailPesanans->map(fn($detail) => $detail->layanan->nama_layanan)->join(', ') }}</span></div>
                    <div><span class="info-label">Berat</span><span class="info-value">{{ $order->berat !== null ? number_format($order->berat,1,',','.').' kg' : 'Menunggu ditimbang kasir' }}</span></div>
                    <div><span class="info-label">Total biaya</span><span class="info-value price">{{ $order->berat !== null ? 'Rp '.number_format($order->total_harga,0,',','.') : 'Menunggu hasil timbang' }}</span></div>
                    <div><span class="info-label">Tagihan</span>@if($order->berat === null)<span class="bill-status">Menunggu ditimbang</span>@elseif($remaining <= 0)<span class="bill-status is-paid">Lunas</span>@else<span class="bill-status">Sisa Rp {{ number_format($remaining,0,',','.') }}</span>@endif</div>
                    @php($chosenMethod = $order->pembayarans->firstWhere('status_bayar','belum_lunas')?->metode_bayar)
                    @if ($chosenMethod)<div><span class="info-label">Metode pilihan</span><span class="info-value">{{ strtoupper($chosenMethod) }}</span></div>@endif
                </div>
                <div class="tracking"><p class="tracking-title">Tracking laundry</p><div class="tracking-steps">
                    @foreach ($trackingStages as $stageKey => $stageLabel)
                        @php($stageIndex = $loop->index)
                        <div class="tracking-step {{ $stageIndex < $currentStage ? 'is-done' : '' }} {{ $stageIndex === $currentStage ? 'is-current' : '' }}"><span class="step-dot">{{ $stageIndex < $currentStage ? '✓' : ($stageIndex + 1) }}</span><span class="step-label">{{ $stageLabel }}</span></div>
                    @endforeach
                </div></div>
                <footer class="order-footer"><span>Pembayaran: {{ $order->pembayarans->whereIn('status_bayar',['lunas','dibayar_sebagian'])->map(fn($payment) => ucfirst($payment->metode_bayar ?? 'pembayaran'))->unique()->join(', ') ?: 'Belum dibayar' }}</span><span>{{ $order->berat === null ? 'Kasir akan mengukur berat cucian dan memperbarui tagihan.' : ($remaining <= 0 ? 'Terima kasih telah menggunakan LaundryGo.' : 'Silakan selesaikan pembayaran melalui kasir.') }}</span></footer>
            </article>
        @empty
            <div class="no-orders">Kamu belum memiliki pesanan. Yuk, buat pesanan pertamamu.</div>
        @endforelse
        <div id="orders-no-match" class="no-orders" hidden>Tidak ada pesanan yang cocok dengan pencarian.</div>
    </div>
</section>

<section id="profile" class="customer-card customer-section">
    <h2>Profil pelanggan</h2><p class="customer-intro">Pastikan informasi kontak dan alamat penjemputanmu tetap benar.</p>
    <div class="profile-meta"><span>Terdaftar sejak {{ $pelanggan->tanggal_daftar?->format('d M Y') ?? '—' }}</span><span>{{ auth()->user()->email }}</span></div>
    <form class="customer-profile" method="POST" action="{{ route('pelanggan.profile.update') }}">
        @csrf @method('PATCH')
        <div class="field"><label for="profile-name">Nama</label><input id="profile-name" name="name" value="{{ old('name',auth()->user()->name) }}" required></div>
        <div class="field"><label for="profile-phone">Nomor HP</label><input id="profile-phone" name="no_hp" value="{{ old('no_hp',auth()->user()->no_hp) }}" required></div>
        <div class="field full"><label for="profile-address">Alamat</label><textarea id="profile-address" name="alamat" required>{{ old('alamat',$pelanggan->alamat) }}</textarea></div>
        <div class="field full"><button class="btn" type="submit">Simpan profil</button></div>
    </form>
</section>

<script>
    (() => {
        const search = document.getElementById('order-search');
        const cards = [...document.querySelectorAll('.customer-order[data-search]')];
        const noMatch = document.getElementById('orders-no-match');
        const counter = document.getElementById('order-count');
        search?.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase('id');
            let visible = 0;
            cards.forEach((card) => {
                card.hidden = !card.dataset.search.includes(query);
                if (!card.hidden) visible++;
            });
            counter.textContent = `${visible} pesanan`;
            noMatch.hidden = visible > 0 || cards.length === 0;
        });

        const sections = [...document.querySelectorAll('.customer-section[id]')];
        const links = [...document.querySelectorAll('.customer-nav a[href^="#"], .mobile-bottom-nav a[href^="#"]')];
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((link) => link.hash === `#${entry.target.id}` ? link.setAttribute('aria-current','location') : link.removeAttribute('aria-current'));
            }), { rootMargin:'-20% 0px -68% 0px' });
            sections.forEach((section) => observer.observe(section));
        }
    })();
</script>
@endsection
