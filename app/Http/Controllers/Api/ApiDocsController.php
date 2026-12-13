<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ApiDocsController extends Controller
{
    public function index()
    {
        return view('api.dokumentasi');
    }

    public function openapi()
    {
        return response()->json([
            'openapi' => '3.0.3',
            'info' => ['title' => 'SIMNILAI API', 'version' => '1.0.0', 'description' => 'API JSON untuk dashboard admin, dosen, dan mahasiswa.'],
            'servers' => [['url' => url('/')]],
            'components' => ['securitySchemes' => ['bearerAuth' => ['type' => 'http', 'scheme' => 'bearer']]],
            'security' => [['bearerAuth' => []]],
            'paths' => [
                '/api/login' => ['post' => ['summary' => 'Login dan membuat token API', 'security' => [], 'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => ['type' => 'object', 'required' => ['username', 'password'], 'properties' => ['username' => ['type' => 'string'], 'password' => ['type' => 'string', 'format' => 'password'], 'nama_perangkat' => ['type' => 'string']]]]]], 'responses' => ['200' => ['description' => 'Token bearer'], '422' => ['description' => 'Kredensial tidak valid']]]],
                '/api/logout' => ['delete' => ['summary' => 'Mencabut token yang sedang digunakan', 'responses' => ['200' => ['description' => 'Token dicabut']]]],
                '/api/me' => ['get' => ['summary' => 'Profil dan peran akun aktif', 'responses' => ['200' => ['description' => 'Profil akun'], '401' => ['description' => 'Kredensial tidak valid']]]],
                '/api/admin/dashboard' => ['get' => ['summary' => 'Ringkasan data admin', 'responses' => ['200' => ['description' => 'Jumlah data dan semester aktif'], '403' => ['description' => 'Khusus admin']]]],
                '/api/dosen/dashboard' => ['get' => ['summary' => 'Kelas yang diampu dosen', 'responses' => ['200' => ['description' => 'Daftar kelas dan jumlah mahasiswa'], '403' => ['description' => 'Khusus dosen']]]],
                '/api/mahasiswa/dashboard' => ['get' => ['summary' => 'Data akademik mahasiswa', 'responses' => ['200' => ['description' => 'KRS, sesi pertemuan, absensi, dan pengumuman']]]],
                '/api/mahasiswa/krs' => ['post' => ['summary' => 'Ambil kelas ke KRS', 'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => ['type' => 'object', 'required' => ['kelas_id'], 'properties' => ['kelas_id' => ['type' => 'integer', 'example' => 1]]]]]], 'responses' => ['201' => ['description' => 'Kelas masuk KRS'], '422' => ['description' => 'Validasi atau bentrok jadwal']]]],
                '/api/mahasiswa/krs/{krs}' => ['delete' => ['summary' => 'Keluarkan kelas dari KRS', 'parameters' => [['name' => 'krs', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['200' => ['description' => 'Kelas dikeluarkan'], '404' => ['description' => 'KRS bukan milik akun ini']]]],
                '/api/mahasiswa/pertemuan/{pertemuan}/absensi' => ['post' => ['summary' => 'Check-in kehadiran mahasiswa', 'parameters' => [['name' => 'pertemuan', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'integer']]], 'responses' => ['201' => ['description' => 'Kehadiran tercatat'], '409' => ['description' => 'Sudah check-in'], '422' => ['description' => 'Sesi ditutup dosen']]]],
            ],
        ]);
    }
}
