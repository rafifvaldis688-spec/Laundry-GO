@extends('layouts.app')

@section('title', 'Pengaturan Akun · LaundryGo')

@section('content')
<div class="page-heading">
    <div><p class="eyebrow">AKUN SAYA</p><h1>Pengaturan akun</h1><p class="muted">Perbarui informasi akun dan kata sandi Anda.</p></div>
    <a class="btn secondary" href="{{ route(auth()->user()->role.'.dashboard') }}">Kembali ke dashboard</a>
</div>

<section class="card" style="max-width:760px">
    <h2>Informasi profil</h2>
    <form method="POST" action="{{ route('account.settings.update') }}" class="stack">
        @csrf
        @method('PATCH')
        <div class="form-grid">
            <div class="field"><label for="settings-name">Nama</label><input id="settings-name" name="name" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" required></div>
            <div class="field"><label for="settings-email">Email</label><input id="settings-email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email" required></div>
            <div class="field full"><label for="settings-phone">Nomor HP</label><input id="settings-phone" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" autocomplete="tel"></div>
        </div>
        <hr style="width:100%;border:0;border-top:1px solid #e8eef3;margin:8px 0">
        <h2 style="margin:0">Ubah kata sandi <span class="muted" style="font-size:.8rem;font-weight:500">(opsional)</span></h2>
        <p class="muted" style="margin:0;font-size:.86rem">Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>
        <div class="form-grid">
            <div class="field full"><label for="settings-current-password">Kata sandi saat ini</label><input id="settings-current-password" type="password" name="current_password" autocomplete="current-password"></div>
            <div class="field"><label for="settings-password">Kata sandi baru</label><input id="settings-password" type="password" name="password" minlength="8" autocomplete="new-password"></div>
            <div class="field"><label for="settings-password-confirmation">Ulangi kata sandi baru</label><input id="settings-password-confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password"></div>
        </div>
        <div><button class="btn" type="submit">Simpan pengaturan</button></div>
    </form>
</section>
@endsection
