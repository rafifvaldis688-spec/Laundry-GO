@extends('layouts.app')

@section('title', 'Dashboard Kasir · LaundryGo')

@section('content')
<style>
    .cashier-hero { position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between; gap:22px; padding:clamp(24px,4vw,38px); border-radius:22px; color:white; background:linear-gradient(115deg,#11243a 0%,#13456a 64%,#0b87b5 100%); }
    .cashier-hero::after { content:""; position:absolute; width:260px; height:260px; right:-70px; bottom:-190px; border:1px solid #ffffff2e; border-radius:50%; box-shadow:0 0 0 34px #ffffff0b,0 0 0 68px #ffffff08; }
    .cashier-hero h1 { color:#fff; }
    .cashier-hero .eyebrow { color:#8de1ff; }
    .cashier-hero p:last-child { margin-bottom:0; color:#d2e5f2; }
    .cashier-date { position:relative; z-index:1; padding:11px 14px; border:1px solid #ffffff35; border-radius:12px; color:#e0f3ff; background:#ffffff12; font-size:.84rem; white-space:nowrap; }
    .cashier-nav { position:sticky; top:64px; z-index:4; display:flex; gap:7px; overflow-x:auto; margin:18px 0; padding:9px; border:1px solid #e0eaf2; border-radius:13px; background:#ffffffed; backdrop-filter:blur(12px); scrollbar-width:thin; }
    .cashier-nav a { flex:none; padding:9px 13px; border-radius:8px; color:#526a80; font-size:.82rem; font-weight:700; }
    .cashier-nav a:hover,.cashier-nav a[aria-current="location"] { color:#087eca; background:#eaf5fc; }
    .cashier-section { scroll-margin-top:135px; margin-top:22px; }
    .cashier-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:14px; }
    .cashier-stat { position:relative; overflow:hidden; min-height:132px; padding:19px; border:1px solid #e2eaf1; border-radius:16px; background:#fff; box-shadow:0 8px 24px #14324d08; transition:transform .18s,box-shadow .18s; }
    .cashier-stat:hover { transform:translateY(-3px); box-shadow:0 14px 28px #14324d12; }
    .cashier-stat-label { display:flex; align-items:center; gap:9px; color:#708398; font-size:.8rem; font-weight:650; }
    .cashier-stat-icon { display:grid; width:31px; height:31px; place-items:center; border-radius:9px; color:var(--icon); background:var(--accent); font-size:.75rem; font-weight:800; }
    .cashier-stat strong { display:block; margin-top:14px; color:#102c46; font-size:1.48rem; letter-spacing:-.04em; }
    .cashier-stat small { display:block; margin-top:4px; color:#8393a3; font-size:.74rem; }
    .cashier-card { padding:22px; border:1px solid #e0eaf2; border-radius:16px; background:#fff; box-shadow:0 8px 24px #14324d08; }
    .cashier-card h2 { margin:0; color:#142e47; font-size:1.1rem; }
    .cashier-card-intro { margin:5px 0 18px; color:#7a8da0; font-size:.83rem; }
    .cashier-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .cashier-grid .field { min-width:0; }
    .cashier-grid .full { grid-column:1/-1; }
    .calculator { display:flex; align-items:center; gap:10px; padding:12px 14px; border:1px solid #cfe9f6; border-radius:11px; color:#436b85; background:#f0f9fe; font-size:.84rem; }
    .calculator strong { color:#087eca; font-size:1rem; }
    .cashier-toolbar { display:flex; flex-wrap:wrap; align-items:center; gap:9px; margin:16px 0; }
    .cashier-toolbar input { width:min(290px,100%); }
    .cashier-toolbar select { width:auto; min-width:160px; }
    .cashier-order-list { display:grid; gap:13px; }
    .order-card { padding:18px; border:1px solid #e2eaf1; border-radius:15px; background:linear-gradient(145deg,#fff,#fbfdff); transition:border-color .18s,box-shadow .18s; }
    .order-card:hover { border-color:#c8dfed; box-shadow:0 10px 24px #14324d0b; }
    .order-head { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; padding-bottom:14px; border-bottom:1px solid #edf1f5; }
    .order-id { display:flex; align-items:center; gap:8px; color:#183752; font-size:1rem; font-weight:800; }
    .copy-order { display:grid; width:29px; height:29px; place-items:center; border:1px solid #dbe7ef; border-radius:8px; color:#56718a; background:white; cursor:pointer; }
    .copy-order:hover { color:#087eca; background:#eff8fd; }
    .order-date { margin-top:5px; color:#8494a4; font-size:.77rem; }
    .order-main { display:grid; grid-template-columns:minmax(180px,1.2fr) minmax(130px,.8fr) minmax(160px,1fr); gap:18px; padding:15px 0; }
    .order-label { display:block; margin-bottom:5px; color:#8696a5; font-size:.7rem; font-weight:750; letter-spacing:.08em; text-transform:uppercase; }
    .order-value { color:#29455e; font-size:.88rem; font-weight:700; }
    .order-subvalue { margin-top:4px; color:#8393a3; font-size:.78rem; }
    .order-total { color:#087eca; font-size:1.05rem; font-weight:800; }
    .order-actions { display:grid; grid-template-columns:minmax(170px,.8fr) minmax(240px,1.2fr); gap:14px; padding-top:14px; border-top:1px solid #edf1f5; }
    .order-actions details { min-width:0; }
    .order-actions summary,.customers-area summary { width:max-content; max-width:100%; padding:8px 10px; border:1px solid #dce8f0; border-radius:8px; color:#087eca; background:#f8fbfe; cursor:pointer; font-size:.78rem; font-weight:700; }
    .order-actions details[open] summary,.customers-area details[open] summary { margin-bottom:10px; }
    .payment-form { display:grid; grid-template-columns:minmax(120px,1fr) minmax(115px,.8fr) auto; align-items:end; gap:8px; }
    .payment-form .field { min-width:0; }
    .payment-form label { font-size:.72rem; }
    .payment-form input,.payment-form select { min-height:38px; padding:8px; font-size:.8rem; }
    .paid-list { margin-top:9px; color:#7a8da0; font-size:.75rem; }
    .customer-table { min-width:680px; }
    .customer-edit summary { white-space:nowrap; }
    .no-orders { padding:36px 18px; border:1px dashed #d6e3ed; border-radius:13px; color:#7b8da0; text-align:center; }
    .copy-toast { position:fixed; right:20px; bottom:20px; z-index:20; padding:11px 15px; border-radius:10px; color:white; background:#0b3555; box-shadow:0 8px 24px #061a2c40; opacity:0; transform:translateY(8px); pointer-events:none; transition:.2s; }
    .copy-toast.is-visible { opacity:1; transform:translateY(0); }
    @media(max-width:850px){.cashier-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.order-main{grid-template-columns:repeat(2,minmax(0,1fr))}.order-actions{grid-template-columns:1fr 1.3fr}}
    @media(max-width:640px){.cashier-nav{display:none}.cashier-section{scroll-margin-top:78px}.cashier-hero{align-items:flex-start;flex-direction:column;padding:24px;border-radius:18px}.cashier-date{font-size:.78rem}.cashier-card{padding:16px}.cashier-grid{grid-template-columns:1fr}.cashier-grid .full{grid-column:auto}.order-head{align-items:flex-start}.order-main{grid-template-columns:1fr 1fr;gap:13px}.order-actions{grid-template-columns:1fr}.payment-form{grid-template-columns:1fr 1fr}.payment-form button{grid-column:1/-1}.cashier-toolbar input,.cashier-toolbar select{width:100%}}
    @media(max-width:390px){.cashier-stats{gap:8px}.cashier-stat{min-height:120px;padding:13px}.cashier-stat strong{font-size:1.18rem}.cashier-stat-label{font-size:.72rem}.order-card{padding:14px}.order-main{gap:11px}.order-value{font-size:.81rem}}
    @media print {
        @page { size:A4 portrait; margin:12mm; }
        .topbar,.notice,.cashier-hero,.cashier-nav,.cashier-section:not(#financial-report),.mobile-bottom-nav,.copy-toast { display:none !important; }
        .shell { width:100%; margin:0; }
        #financial-report { display:block !important; margin:0; padding:0; border:0; box-shadow:none; }
        #financial-report .table-wrap { overflow:visible; }
        #financial-report table { min-width:0; width:100%; border-collapse:collapse; font-size:9pt; }
        #financial-report th,#financial-report td { padding:7px; border-bottom:1px solid #bbb; text-align:left; }
        #financial-report th { background:#eee !important; }
    }
    @media(prefers-reduced-motion:reduce){.cashier-stat,.order-card,.copy-toast{transition:none}}
</style>

<section class="cashier-hero">
    <div><p class="eyebrow">PANEL KASIR</p><h1>Operasional laundry</h1><p>Kelola pesanan masuk, status cucian, dan pembayaran pelanggan.</p></div>
    <div class="cashier-date">{{ now()->translatedFormat('l, d F Y') }}</div>
</section>

<nav class="cashier-nav" aria-label="Navigasi dashboard kasir">
    <a href="#overview">Ringkasan</a><a href="#new-order">Catat pesanan</a><a href="#orders">Pesanan & pembayaran</a><a href="#financial-report">Laporan</a><a href="#customers">Pelanggan</a>
</nav>

<section id="overview" class="cashier-section">
    <div class="cashier-stats">
        <article class="cashier-stat" style="--accent:#e7f4ff;--icon:#147dbc"><div class="cashier-stat-label"><span class="cashier-stat-icon">PS</span>Pesanan hari ini</div><strong>{{ $todayOrderCount }}</strong><small>{{ $orders->count() }} pesanan dalam daftar</small></article>
        <article class="cashier-stat" style="--accent:#fff3d9;--icon:#b47b13"><div class="cashier-stat-label"><span class="cashier-stat-icon">PR</span>Dalam proses</div><strong>{{ $activeOrderCount }}</strong><small>Belum selesai atau diambil</small></article>
        <article class="cashier-stat" style="--accent:#e8f8ef;--icon:#258457"><div class="cashier-stat-label"><span class="cashier-stat-icon">SA</span>Siap diambil</div><strong>{{ $readyOrderCount }}</strong><small>Menunggu pelanggan</small></article>
        <article class="cashier-stat" style="--accent:#f1ecff;--icon:#7452bd"><div class="cashier-stat-label"><span class="cashier-stat-icon">RP</span>Pembayaran hari ini</div><strong>Rp {{ number_format($todayRevenue,0,',','.') }}</strong><small>{{ now()->translatedFormat('d F Y') }}</small></article>
    </div>
</section>

<section id="new-order" class="cashier-section cashier-card">
    <h2>Catat pesanan baru</h2><p class="cashier-card-intro">Pilih pelanggan dan layanan. Total biaya dihitung otomatis dari berat cucian.</p>
    @if ($customers->isEmpty() || $services->isEmpty())
        <div class="no-orders">Tambahkan pelanggan dan layanan melalui panel ini atau dashboard admin sebelum mencatat pesanan.</div>
    @else
        <form class="cashier-grid" method="POST" action="{{ route('kasir.orders.store') }}">
            @csrf
            <div class="field"><label for="cashier-customer">Pelanggan</label><select id="cashier-customer" name="pelanggan_id" required>@foreach ($customers as $customer)<option value="{{ $customer->id }}">{{ $customer->user->name }} · {{ $customer->user->no_hp ?: $customer->user->email }}</option>@endforeach</select></div>
            <div class="field"><label for="cashier-service">Layanan</label><select id="cashier-service" name="layanan_id" required>@foreach ($services as $service)<option value="{{ $service->id }}" data-price="{{ $service->harga_per_kg }}">{{ $service->nama_layanan }} · Rp {{ number_format($service->harga_per_kg,0,',','.') }}/kg</option>@endforeach</select></div>
            <div class="field"><label for="cashier-weight">Berat cucian (kg)</label><input id="cashier-weight" type="number" name="berat" min="0.1" max="500" step="0.1" placeholder="Contoh: 4" required></div>
            <div class="field" style="align-self:end"><button class="btn" type="submit">Catat pesanan</button></div>
            <div class="full calculator"><span>Perkiraan total</span><strong id="cashier-estimate" aria-live="polite">Rp 0</strong></div>
        </form>
    @endif
</section>

<section id="orders" class="cashier-section cashier-card">
    <div class="section-title" style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px"><div><h2>Pesanan & pembayaran</h2><p class="cashier-card-intro">Perbarui progres cucian dan catat pembayaran masuk.</p></div><span class="badge">{{ $orders->count() }} pesanan</span></div>
    <div class="cashier-toolbar">
        <input type="search" id="order-search" placeholder="Cari nomor atau nama pelanggan…" aria-label="Cari pesanan">
        <select id="order-status-filter" aria-label="Filter status pesanan"><option value="">Semua status</option><option value="menunggu timbang">Menunggu timbang</option><option value="menunggu">Menunggu</option><option value="dicuci">Dicuci</option><option value="disetrika">Disetrika</option><option value="siap diambil">Siap diambil</option><option value="selesai">Selesai</option><option value="diambil">Diambil</option></select>
        <span id="order-result-count" class="muted" aria-live="polite" style="font-size:.8rem">{{ $orders->count() }} pesanan</span>
    </div>
    <div id="order-list" class="cashier-order-list">
        @forelse ($orders as $order)
            @php($paid = (float) $order->pembayarans->whereIn('status_bayar',['lunas','dibayar_sebagian'])->sum('jumlah_bayar'))
            @php($remaining = max(0, (float)$order->total_harga - $paid))
            <article class="order-card" data-search="{{ strtolower('#'.$order->id.' '.$order->pelanggan->user->name) }}" data-status="{{ str_replace('_',' ',$order->status) }}">
                <header class="order-head">
                    <div><div class="order-id">Pesanan #{{ $order->id }} <button class="copy-order" type="button" data-copy="{{ $order->id }}" aria-label="Salin nomor pesanan {{ $order->id }}" title="Salin nomor pesanan">⧉</button></div><div class="order-date">{{ $order->tanggal_pesanan->format('d M Y') }} · dibuat oleh {{ $order->kasir?->name ?? 'Pelanggan' }}</div></div>
                    <span class="badge {{ in_array($order->status,['selesai','diambil'])?'green':'amber' }}">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span>
                </header>
                <div class="order-main">
                    <div><span class="order-label">Pelanggan</span><div class="order-value">{{ $order->pelanggan->user->name }}</div><div class="order-subvalue">{{ $order->pelanggan->user->no_hp ?: $order->pelanggan->user->email }}</div></div>
                    <div><span class="order-label">Layanan & berat</span><div class="order-value">{{ $order->layanan?->nama_layanan ?? $order->detailPesanans->map(fn($detail) => $detail->layanan->nama_layanan)->join(', ') }}</div><div class="order-subvalue">{{ $order->berat !== null ? number_format($order->berat,1,',','.').' kg' : 'Belum ditimbang' }}</div></div>
                    <div><span class="order-label">Total biaya</span><div class="order-total">{{ $order->berat !== null ? 'Rp '.number_format($order->total_harga,0,',','.') : 'Menunggu timbang' }}</div><div class="order-subvalue">@if($order->berat === null)<span class="badge amber">Tagihan belum dihitung</span>@elseif($remaining <= 0)<span class="badge green">Lunas</span>@else Sisa tagihan Rp {{ number_format($remaining,0,',','.') }}@endif</div></div>
                </div>
                <div class="order-actions">
                    @if ($order->berat === null)
                        <details open><summary>Catat hasil timbang</summary><form class="inline-form" method="POST" action="{{ route('kasir.orders.weight',$order) }}">@csrf @method('PATCH')
                            <label for="weight-{{ $order->id }}">Berat cucian (kg)</label><input id="weight-{{ $order->id }}" type="number" name="berat" min="0.1" max="500" step="0.1" placeholder="Contoh: 4" required><button class="btn small" type="submit">Simpan berat & hitung total</button>
                        </form></details>
                    @else
                    <details><summary>Perbarui status</summary><form class="inline-form" method="POST" action="{{ route('kasir.orders.status',$order) }}">@csrf @method('PATCH')
                        <select name="status" aria-label="Status pesanan #{{ $order->id }}"><option value="menunggu" @selected($order->status==='menunggu')>Menunggu</option><option value="dicuci" @selected($order->status==='dicuci')>Dicuci</option><option value="disetrika" @selected($order->status==='disetrika')>Disetrika</option><option value="siap_diambil" @selected($order->status==='siap_diambil')>Siap diambil</option><option value="selesai" @selected($order->status==='selesai')>Selesai</option><option value="diambil" @selected($order->status==='diambil')>Diambil</option></select><button class="btn small" type="submit">Simpan status</button>
                    </form></details>
                    @if ($remaining > 0)
                        @php($preferredMethod = $order->pembayarans->firstWhere('status_bayar','belum_lunas')?->metode_bayar)
                        <details><summary>Terima pembayaran</summary><form class="payment-form" method="POST" action="{{ route('kasir.payments.store',$order) }}">@csrf
                            <div class="field"><label>Jumlah (maks Rp {{ number_format($remaining,0,',','.') }})</label><input type="number" name="jumlah_bayar" min="1" max="{{ $remaining }}" step="1" value="{{ $remaining }}" required></div>
                            <div class="field"><label>Metode @if($preferredMethod)<small>(pilihan pelanggan: {{ strtoupper($preferredMethod) }})</small>@endif</label><select name="metode_bayar"><option value="tunai" @selected($preferredMethod === 'tunai')>Tunai</option><option value="transfer" @selected($preferredMethod === 'transfer')>Transfer</option><option value="qris" @selected($preferredMethod === 'qris')>QRIS</option></select></div>
                            <button class="btn small" type="submit">Simpan pembayaran</button>
                        </form></details>
                    @else
                        <div><span class="badge green">Pembayaran lunas</span></div>
                    @endif
                    @endif
                </div>
                @if ($paid > 0)<div class="paid-list">Pembayaran tercatat: @foreach($order->pembayarans->whereIn('status_bayar',['lunas','dibayar_sebagian']) as $payment){{ ucfirst($payment->metode_bayar ?? 'pembayaran') }} Rp {{ number_format($payment->jumlah_bayar,0,',','.') }}@if(!$loop->last) · @endif @endforeach</div>@endif
            </article>
        @empty
            <div class="no-orders">Belum ada pesanan. Pesanan baru akan muncul di sini.</div>
        @endforelse
        <div id="orders-no-match" class="no-orders" hidden>Tidak ada pesanan yang cocok dengan pencarian.</div>
    </div>
</section>

@php($financialPayments = $orders->flatMap(fn($order) => $order->pembayarans->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])->map(fn($payment) => ['payment' => $payment, 'order' => $order])))
<section id="financial-report" class="cashier-section cashier-card">
    <div class="section-title" style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px"><div><h2>Laporan pembayaran</h2><p class="cashier-card-intro">Riwayat pembayaran yang sudah diterima dari seluruh pesanan.</p></div><button class="btn" type="button" onclick="window.print()">Cetak laporan</button></div>
    <div class="table-wrap"><table class="customer-table"><thead><tr><th>Tanggal bayar</th><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Jumlah diterima</th></tr></thead><tbody>
        @forelse($financialPayments as $entry)
            <tr><td>{{ $entry['payment']->tanggal_bayar?->format('d/m/Y H:i') ?? '—' }}</td><td>#{{ $entry['order']->id }}</td><td>{{ $entry['order']->pelanggan?->user?->name ?? 'Pelanggan dihapus' }}</td><td>{{ ucfirst($entry['payment']->metode_bayar ?? 'lainnya') }}</td><td>Rp {{ number_format($entry['payment']->jumlah_bayar,0,',','.') }}</td></tr>
        @empty
            <tr><td colspan="5" class="no-orders">Belum ada pembayaran yang diterima.</td></tr>
        @endforelse
    </tbody><tfoot><tr><th colspan="4" style="text-align:right">Total diterima</th><th>Rp {{ number_format($financialPayments->sum(fn($entry) => (float) $entry['payment']->jumlah_bayar),0,',','.') }}</th></tr></tfoot></table></div>
    <p class="muted" style="margin-top:12px;font-size:.78rem">Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB · LaundryGo</p>
</section>

<section id="customers" class="cashier-section cashier-card customers-area">
    <h2>Kelola pelanggan</h2><p class="cashier-card-intro">Daftarkan pelanggan baru atau perbarui kontak dan alamat.</p>
    <details style="margin-bottom:18px"><summary>+ Tambah pelanggan</summary>
        <form class="cashier-grid" method="POST" action="{{ route('kasir.customers.store') }}" style="margin-top:14px">@csrf
            <div class="field"><label for="new-customer-name">Nama</label><input id="new-customer-name" name="name" required></div><div class="field"><label for="new-customer-email">Email untuk login</label><input id="new-customer-email" type="email" name="email" required></div><div class="field"><label for="new-customer-phone">Nomor HP</label><input id="new-customer-phone" name="no_hp"></div><div class="field"><label for="new-customer-password">Kata sandi awal</label><input id="new-customer-password" type="password" name="password" minlength="8" required></div><div class="field full"><label for="new-customer-address">Alamat</label><input id="new-customer-address" name="alamat"></div><div class="field full"><button class="btn" type="submit">Buat akun pelanggan</button></div>
        </form>
    </details>
    <div class="cashier-toolbar"><input type="search" id="customer-search" placeholder="Cari nama, email, atau nomor HP…" aria-label="Cari pelanggan"><span id="customer-result-count" class="muted" aria-live="polite" style="font-size:.8rem">{{ $customers->count() }} pelanggan</span></div>
    <div class="table-wrap"><table class="customer-table" id="customers-table"><thead><tr><th>Pelanggan</th><th>Kontak</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($customers as $customer)
            <tr data-search="{{ strtolower($customer->user->name.' '.$customer->user->email.' '.$customer->user->no_hp) }}"><td><strong>{{ $customer->user->name }}</strong></td><td>{{ $customer->user->email }}<br>{{ $customer->user->no_hp ?: '—' }}</td><td>{{ $customer->alamat ?: '—' }}</td><td>
                <details class="customer-edit"><summary>Edit pelanggan</summary><form class="stack" method="POST" action="{{ route('kasir.customers.update',$customer) }}">@csrf @method('PATCH')<div class="field"><label>Nama</label><input name="name" value="{{ $customer->user->name }}" required></div><div class="field"><label>Nomor HP</label><input name="no_hp" value="{{ $customer->user->no_hp }}"></div><div class="field"><label>Alamat</label><textarea name="alamat">{{ $customer->alamat }}</textarea></div><button class="btn small" type="submit">Simpan pelanggan</button></form></details>
            </td></tr>
        @empty<tr><td colspan="4" class="empty">Belum ada pelanggan.</td></tr>@endforelse
    </tbody></table></div>
</section>

<div id="copy-toast" class="copy-toast" role="status" aria-live="polite">Nomor pesanan disalin</div>

<script>
    (() => {
        const service = document.getElementById('cashier-service');
        const weight = document.getElementById('cashier-weight');
        const estimate = document.getElementById('cashier-estimate');
        const currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
        const updateEstimate = () => {
            if (!estimate) return;
            const kg = Number(weight?.value ?? 0);
            const price = Number(service?.selectedOptions[0]?.dataset.price ?? 0);
            estimate.textContent = currency.format(kg > 0 ? kg * price : 0);
        };
        service?.addEventListener('change', updateEstimate);
        weight?.addEventListener('input', updateEstimate);
        updateEstimate();

        const filter = (searchId, tableSelector, statusId = null) => {
            const query = document.getElementById(searchId)?.value.trim().toLocaleLowerCase('id') ?? '';
            const status = statusId ? document.getElementById(statusId)?.value ?? '' : '';
            const rows = [...document.querySelectorAll(tableSelector)];
            let visible = 0;
            rows.forEach((row) => {
                const match = row.dataset.search.includes(query) && (!status || row.dataset.status === status);
                row.hidden = !match;
                if (match) visible++;
            });
            if (searchId === 'order-search') {
                document.getElementById('order-result-count').textContent = `${visible} pesanan`;
                document.getElementById('orders-no-match').hidden = visible > 0 || rows.length === 0;
            } else {
                document.getElementById('customer-result-count').textContent = `${visible} pelanggan`;
            }
        };
        document.getElementById('order-search')?.addEventListener('input', () => filter('order-search', '.order-card[data-search]', 'order-status-filter'));
        document.getElementById('order-status-filter')?.addEventListener('change', () => filter('order-search', '.order-card[data-search]', 'order-status-filter'));
        document.getElementById('customer-search')?.addEventListener('input', () => filter('customer-search', '#customers-table tbody tr[data-search]'));

        const sections = [...document.querySelectorAll('.cashier-section[id]')];
        const links = [...document.querySelectorAll('.cashier-nav a[href^="#"], .mobile-bottom-nav a[href^="#"]')];
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                links.forEach((link) => link.hash === `#${entry.target.id}` ? link.setAttribute('aria-current', 'location') : link.removeAttribute('aria-current'));
            }), { rootMargin: '-20% 0px -68% 0px' });
            sections.forEach((section) => observer.observe(section));
        }

        const toast = document.getElementById('copy-toast');
        let toastTimer;
        document.querySelectorAll('.copy-order').forEach((button) => button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(`#${button.dataset.copy}`);
                toast.textContent = `Nomor pesanan #${button.dataset.copy} disalin`;
                toast.classList.add('is-visible');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 2200);
            } catch {
                toast.textContent = `Nomor pesanan: #${button.dataset.copy}`;
                toast.classList.add('is-visible');
                window.clearTimeout(toastTimer);
                toastTimer = window.setTimeout(() => toast.classList.remove('is-visible'), 3000);
            }
        }));
    })();
</script>
@endsection
