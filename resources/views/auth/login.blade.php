<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — KostKita</title>
    <link rel="stylesheet" href="{{ asset('css/kostkita.css') }}">
</head>
<body>
<div class="login">
    <div class="login-left">
        <h1>KostKita</h1>
        <p>Kelola kost dengan praktis dan teratur.</p>
    </div>
    <div class="login-right">
        <div class="login-card">
            <h2>Masuk ke KostKita</h2>
            <p class="sub">Silakan masukkan akun Anda.</p>

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    @error('email') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input id="password" type="password" name="password" placeholder="••••••••••" required>
                    @error('password') <div class="err">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn block">Masuk</button>
            </form>

            {{-- Nomor WhatsApp pengelola. Boleh ditulis 08..., +62..., atau dengan spasi/strip,
                 karena akan otomatis diubah ke format internasional (62...) --}}
            @php
                $nomorAsli = '08138172894';

                // Ambil angkanya saja
                $nomorWa = preg_replace('/\D/', '', $nomorAsli);

                // Ganti 0 di depan dengan kode negara 62
                if (str_starts_with($nomorWa, '0')) {
                    $nomorWa = '62' . substr($nomorWa, 1);
                }

                $pesanWa = 'Halo pengelola KostKita, saya ingin dibuatkan akun penghuni.';
            @endphp
            <div class="foot">
                Belum memiliki akun?
                <a href="https://wa.me/{{ $nomorWa }}?text={{ rawurlencode($pesanWa) }}"
                   target="_blank" rel="noopener"
                   style="color:#1f7a78;font-weight:700;text-decoration:underline;cursor:pointer;">
                    Hubungi pengelola kost.
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
