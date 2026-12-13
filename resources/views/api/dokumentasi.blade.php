<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/svg+xml" href="{{ asset('simnilai.svg') }}?v=1"><title>Dokumentasi API | SIMNILAI</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#F4F6F8;color:#14213D;font:15px Arial,sans-serif}.top{background:#14213D;color:#fff;padding:18px 5%;display:flex;justify-content:space-between;align-items:center}.top a{color:#99F6E4;text-decoration:none}.wrap{max-width:1100px;margin:32px auto;padding:0 20px}.hero{background:linear-gradient(120deg,#14213D,#0F766E);color:#fff;border-radius:18px;padding:30px;margin-bottom:20px}.hero h1{margin:0 0 8px}.hero p{color:#D8F3EE;line-height:1.6;margin:0}.box{background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:22px;margin:16px 0}.box h2{margin-top:0}.note{background:#ECFDF5;color:#065F46;border-radius:9px;padding:13px;margin-top:16px}.auth{background:#F8FAFC;padding:14px;border-radius:9px;line-height:1.7}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:12px;border-bottom:1px solid #E2E8F0;vertical-align:top}th{color:#64748B;font-size:12px;text-transform:uppercase}.verb{font:700 12px monospace;padding:5px 8px;border-radius:6px;background:#CCFBF1;color:#0F766E;white-space:nowrap}.path{font:13px monospace;word-break:break-all}pre{overflow:auto;background:#14213D;color:#E2E8F0;padding:16px;border-radius:10px;line-height:1.5}code{font-family:Consolas,monospace}.btn{display:inline-block;background:#0F766E;color:white;text-decoration:none;padding:10px 14px;border-radius:8px;font-weight:700;margin-right:7px}@media(max-width:700px){.wrap{padding:0 12px;margin:18px auto}.box{padding:15px}.table-wrap{overflow-x:auto}table{min-width:740px}.hero{padding:23px}}
</style></head><body>
<header class="top"><strong>SIMNILAI · API</strong><a href="{{ url('/') }}">Kembali ke aplikasi</a></header>
<main class="wrap">
    <section class="hero"><h1>Dokumentasi API</h1><p>Referensi endpoint JSON SIMNILAI untuk integrasi aplikasi dan pengujian lewat Postman. Endpoint memerlukan autentikasi kecuali spesifikasi OpenAPI.</p></section>
    <section class="box"><h2>Autentikasi token</h2><div class="auth">1. Kirim <code>POST /api/login</code> dengan JSON berisi <code>username</code> dan <code>password</code>.<br>2. Salin nilai <code>data.token</code> dari respons login.<br>3. Kirim token pada setiap endpoint privat melalui header <code>Authorization: Bearer TOKEN</code> dan <code>Accept: application/json</code>.<br>4. Cabut token aktif dengan <code>DELETE /api/logout</code>. Endpoint peran mengembalikan <code>403</code> bila token tidak memiliki peran yang sesuai.</div><div class="note">Token ditampilkan saat login dan disimpan dalam bentuk hash oleh Sanctum. Jangan membagikan token.</div></section>
    <section class="box"><h2>Endpoint tersedia</h2><div class="table-wrap"><table><thead><tr><th>Method</th><th>Endpoint</th><th>Akses</th><th>Keterangan</th></tr></thead><tbody>
        <tr><td><span class="verb">POST</span></td><td class="path">/api/login</td><td>Publik</td><td>Login dan membuat bearer token.</td></tr>
        <tr><td><span class="verb">DELETE</span></td><td class="path">/api/logout</td><td>Token aktif</td><td>Mencabut bearer token.</td></tr>
        <tr><td><span class="verb">GET</span></td><td class="path">/api/me</td><td>Semua peran</td><td>Profil akun dan nama peran.</td></tr>
        <tr><td><span class="verb">GET</span></td><td class="path">/api/admin/dashboard</td><td>Admin</td><td>Jumlah data dan semester aktif.</td></tr>
        <tr><td><span class="verb">GET</span></td><td class="path">/api/dosen/dashboard</td><td>Dosen</td><td>Daftar kelas yang diampu.</td></tr>
        <tr><td><span class="verb">GET</span></td><td class="path">/api/mahasiswa/dashboard</td><td>Mahasiswa</td><td>KRS, sesi pertemuan yang dijadwalkan, absensi, dan pengumuman.</td></tr>
        <tr><td><span class="verb">POST</span></td><td class="path">/api/mahasiswa/krs</td><td>Mahasiswa</td><td>Ambil kelas di semester aktif.</td></tr>
        <tr><td><span class="verb">DELETE</span></td><td class="path">/api/mahasiswa/krs/{krs}</td><td>Pemilik KRS</td><td>Keluarkan kelas selama nilainya belum tersedia.</td></tr>
        <tr><td><span class="verb">POST</span></td><td class="path">/api/mahasiswa/pertemuan/{pertemuan}/absensi</td><td>Mahasiswa peserta kelas</td><td>Check-in selama dosen membuka sesi pertemuan.</td></tr>
    </tbody></table></div>
    <p style="margin-top:18px"><a class="btn" href="{{ route('api.openapi') }}" target="_blank">Buka OpenAPI JSON</a><a class="btn" href="{{ route('api.openapi') }}" download="simnilai-openapi.json">Unduh spesifikasi</a></p></section>
    <section class="box"><h2>Contoh request</h2><h3>Login</h3><pre><code>curl -X POST {{ url('/api/login') }} \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"username":"NIM_USER","password":"PASSWORD","nama_perangkat":"Postman"}'</code></pre>
    <h3>Melihat dashboard mahasiswa</h3><pre><code>curl {{ url('/api/mahasiswa/dashboard') }} \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_DARI_LOGIN"</code></pre>
    <h3>Menambahkan kelas ke KRS</h3><pre><code>curl -X POST {{ url('/api/mahasiswa/krs') }} \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_DARI_LOGIN" \
  -H "Content-Type: application/json" \
  -d '{"kelas_id": 1}'</code></pre></section>
    <section class="box"><h2>Format respons</h2><p>Respons sukses dibungkus dengan properti <code>data</code> atau <code>message</code>. Validasi gagal mengembalikan status <code>422</code> beserta daftar kesalahan.</p><pre><code>{
  "message": "Kelas berhasil ditambahkan ke KRS.",
  "data": {
    "id": 12,
    "mahasiswa_id": 4,
    "kelas_id": 1
  }
}</code></pre></section>
</main></body></html>
