<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#071a30">
    <title>Registrasi pelanggan · LaundryGo</title>
    <style>
        *{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:22px;background:#f3f8fc;color:#10243c;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}.card{width:min(100%,520px);padding:34px;border:1px solid #e2edf5;border-radius:22px;background:#fff;box-shadow:0 24px 80px #0a32531a}.logo{display:block;width:180px;height:120px;margin:-10px auto 14px;object-fit:contain}h1{margin:0;text-align:center;font-size:1.7rem;letter-spacing:-.04em}.intro{margin:8px 0 24px;text-align:center;color:#647b91}form{display:grid;grid-template-columns:1fr 1fr;gap:13px}.field{display:grid;gap:7px}.full{grid-column:1/-1}label{font-size:.83rem;font-weight:650;color:#526a80}input{width:100%;height:45px;padding:0 12px;border:1px solid #d8e4ed;border-radius:10px;font:inherit}button{height:47px;border:0;border-radius:10px;color:white;background:linear-gradient(100deg,#087eca,#11a9e8);font:inherit;font-weight:700;cursor:pointer}.errors{margin-bottom:14px;color:#a22820;font-size:.88rem}.foot{text-align:center;margin:18px 0 0;color:#647b91;font-size:.88rem}.foot a{color:#087eca;font-weight:700}@media(max-width:480px){.card{padding:26px 20px}form{grid-template-columns:1fr}.full{grid-column:auto}}
    </style>
</head>
<body><main class="card">
    <img class="logo" src="{{ asset('images/laundrygo-logo.png') }}" alt="LaundryGo">
    <h1>Buat akun pelanggan</h1><p class="intro">Daftar untuk mulai memesan layanan LaundryGo.</p>
    @if ($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('register.store') }}">@csrf
        <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
        <div class="field"><label for="phone">Nomor HP</label><input id="phone" name="no_hp" value="{{ old('no_hp') }}" autocomplete="tel" required></div>
        <div class="field full"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
        <div class="field full"><label for="address">Alamat</label><input id="address" name="alamat" value="{{ old('alamat') }}" autocomplete="street-address" required></div>
        <div class="field"><label for="password">Kata sandi</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
        <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></div>
        <div class="field full"><button type="submit">Daftar dan masuk</button></div>
    </form>
    <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</main></body>
</html>
