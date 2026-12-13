<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#10253D">
    <link rel="icon" type="image/svg+xml" href="{{ asset('simnilai.svg') }}?v=1">
    <title>Masuk | SIMNILAI</title>
    <style>
        * { box-sizing: border-box; }
        :root { color-scheme: light; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 28px; color: #14213D; background: radial-gradient(circle at 15% 10%, #D5F4EC 0, transparent 32%), #F2F6F8; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        .bingkai { width: min(100%, 1000px); min-height: 590px; display: grid; grid-template-columns: 1fr 1fr; overflow: hidden; background: #fff; border: 1px solid #E2E8F0; border-radius: 24px; box-shadow: 0 28px 80px #10253D20; }
        .sisi-brand { position: relative; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 38px; color: #fff; background: linear-gradient(145deg, #10253D 4%, #123E50 58%, #0F766E 100%); }
        .sisi-brand::before,.sisi-brand::after { position: absolute; content: ""; border: 1px solid #FFFFFF20; border-radius: 50%; pointer-events: none; }
        .sisi-brand::before { width: 420px; height: 420px; right: -220px; top: 90px; }
        .sisi-brand::after { width: 300px; height: 300px; right: -160px; top: 150px; }
        .brand { position: relative; z-index: 1; display: flex; gap: 12px; align-items: center; font-size: 18px; font-weight: 800; letter-spacing: .4px; }
        .brand-mark { width: 42px; height: 42px; display: grid; place-items: center; border: 1px solid #99F6E480; border-radius: 13px; background: #FFFFFF12; color: #99F6E4; font-size: 20px; }
        .brand-copy { position: relative; z-index: 1; margin: auto 0; padding: 36px 0; }
        .brand-eyebrow { color: #99F6E4; font-size: 11px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; }
        .brand-copy h1 { max-width: 390px; margin: 15px 0 14px; font-size: clamp(30px, 4vw, 42px); line-height: 1.12; letter-spacing: -1.2px; }
        .brand-copy p { max-width: 360px; margin: 0; color: #D5E8EA; font-size: 14px; line-height: 1.75; }
        .sisi-brand footer { position: relative; z-index: 1; color: #B8D1D6; font-size: 11px; }
        .sisi-form { display: flex; flex-direction: column; justify-content: center; padding: clamp(30px, 5vw, 64px); }
        .form-heading { margin-bottom: 28px; }
        .form-heading .mini { color: #0F766E; font-size: 11px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; }
        .form-heading h2 { margin: 9px 0 7px; font-size: 29px; letter-spacing: -.6px; }
        .form-heading p { margin: 0; color: #64748B; font-size: 14px; line-height: 1.6; }
        .galat { display: flex; gap: 9px; align-items: flex-start; margin-bottom: 18px; padding: 12px 13px; border: 1px solid #FECACA; border-radius: 10px; background: #FEF2F2; color: #B91C1C; font-size: 13px; line-height: 1.5; }
        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; color: #334155; font-size: 13px; font-weight: 700; }
        .input-wrap { position: relative; }
        input { width: 100%; height: 48px; padding: 0 14px; border: 1px solid #CBD5E1; border-radius: 10px; outline: none; background: #fff; color: #14213D; font: inherit; font-size: 14px; transition: border-color .18s, box-shadow .18s; }
        input::placeholder { color: #94A3B8; }
        input:focus { border-color: #0F766E; box-shadow: 0 0 0 4px #0F766E18; }
        .password-input { padding-right: 72px; }
        .lihat-sandi { position: absolute; top: 50%; right: 9px; transform: translateY(-50%); padding: 7px 9px; border: 0; border-radius: 7px; background: transparent; color: #0F766E; font: inherit; font-size: 11px; font-weight: 700; cursor: pointer; }
        .lihat-sandi:hover { background: #F0FDFA; }
        .tombol-masuk { width: 100%; height: 49px; margin-top: 5px; border: 0; border-radius: 10px; color: #fff; background: linear-gradient(100deg, #0F766E, #0C8A7D); box-shadow: 0 7px 16px #0F766E30; font: inherit; font-size: 14px; font-weight: 800; cursor: pointer; transition: transform .18s, box-shadow .18s; }
        .tombol-masuk:hover { transform: translateY(-1px); box-shadow: 0 10px 20px #0F766E38; }
        .tombol-masuk:focus-visible,.lihat-sandi:focus-visible { outline: 3px solid #5EEAD4; outline-offset: 3px; }
        .petunjuk { margin: 14px 0 0; color: #64748B; text-align: center; font-size: 12px; }
        .docs { display: block; margin-top: 25px; color: #0F766E; text-align: center; font-size: 13px; font-weight: 700; text-decoration: none; }
        .docs:hover { text-decoration: underline; }
        @media(max-width:720px) { body { padding: 14px; place-items: start center; } .bingkai { max-width: 480px; min-height: 0; grid-template-columns: 1fr; border-radius: 19px; } .sisi-brand { min-height: 230px; padding: 24px; } .brand-copy { padding: 24px 0 12px; } .brand-copy h1 { max-width: 360px; margin: 9px 0; font-size: 28px; } .brand-copy p { font-size: 13px; } .sisi-brand footer { display: none; } .sisi-form { padding: 28px 24px 26px; } .form-heading { margin-bottom: 22px; } .form-heading h2 { font-size: 25px; } }
        @media(prefers-reduced-motion:reduce) { *,*::before,*::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body>
    <main class="bingkai">
        <section class="sisi-brand" aria-label="Tentang SIMNILAI">
            <div class="brand"><span class="brand-mark" aria-hidden="true">∑</span><span>SIMNILAI</span></div>
            <div class="brand-copy">
                <span class="brand-eyebrow">Portal akademik</span>
                <h1>Kelola perjalanan akademik dengan lebih mudah.</h1>
                <p>Satu tempat untuk mengelola kelas, jadwal, kehadiran, dan hasil studi mahasiswa.</p>
            </div>
            <footer>Sistem Informasi Pengelolaan Nilai Mahasiswa</footer>
        </section>

        <section class="sisi-form" aria-labelledby="judul-login">
            <div class="form-heading"><span class="mini">Selamat datang kembali</span><h2 id="judul-login">Masuk ke akunmu</h2><p>Gunakan username dan kata sandi yang terdaftar untuk melanjutkan.</p></div>
            @if ($errors->any())<div class="galat" role="alert"><span aria-hidden="true">!</span><span>{{ $errors->first() }}</span></div>@endif
            <form method="POST" action="{{ route('login.proses') }}">
                @csrf
                <div class="field"><label for="username">Username <span style="color:#64748B;font-weight:500">(NIM / NIDN)</span></label><input id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan NIM atau NIDN" autocomplete="username" required autofocus></div>
                <div class="field"><label for="password">Kata sandi</label><div class="input-wrap"><input class="password-input" id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required><button class="lihat-sandi" type="button" aria-controls="password" aria-pressed="false">Lihat</button></div></div>
                <button class="tombol-masuk" type="submit">Masuk</button>
                <p class="petunjuk">Pastikan username dan kata sandi sudah benar.</p>
            </form>
            <a class="docs" href="{{ route('api.docs') }}">Lihat dokumentasi API <span aria-hidden="true">↗</span></a>
        </section>
    </main>
    <script>
        const tombolSandi = document.querySelector('.lihat-sandi');
        const inputSandi = document.querySelector('#password');
        tombolSandi.addEventListener('click', () => {
            const tampil = inputSandi.type === 'password';
            inputSandi.type = tampil ? 'text' : 'password';
            tombolSandi.textContent = tampil ? 'Sembunyi' : 'Lihat';
            tombolSandi.setAttribute('aria-pressed', tampil ? 'true' : 'false');
        });
    </script>
</body>
</html>
