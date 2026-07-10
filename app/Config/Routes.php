<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ============================================================
// GUEST ROUTES (hanya bisa diakses jika BELUM login)
// ============================================================
$routes->group('', ['filter' => 'guest'], function ($routes) {
    $routes->get('/',      'Auth::login');
    $routes->get('login',  'Auth::login');
    $routes->post('login', 'Auth::loginProcess');
});

// Logout (tidak perlu filter khusus)
$routes->get('logout', 'Auth::logout');

// ============================================================
// AUTHENTICATED ROUTES (perlu login)
// ============================================================
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');

    // ---- PROFIL ----
    $routes->get('profil',          'Profil::index');
    $routes->post('profil/update',  'Profil::update');
    $routes->post('profil/password','Profil::password');

    // ---- ADMIN: MANAJEMEN USER ----
    $routes->group('users', ['filter' => 'auth:admin'], function ($routes) {
        $routes->get('/',            'UserManagement::index');
        $routes->get('create',       'UserManagement::create');
        $routes->post('store',       'UserManagement::store');
        $routes->get('edit/(:num)',  'UserManagement::edit/$1');
        $routes->post('update/(:num)','UserManagement::update/$1');
        $routes->post('delete/(:num)','UserManagement::delete/$1');
        $routes->get('detail/(:num)','UserManagement::detail/$1');
    });

    // ---- MATA PELAJARAN (admin) ----
    $routes->group('mapel', ['filter' => 'auth:admin'], function ($routes) {
        $routes->get('/',             'MataPelajaran::index');
        $routes->get('create',        'MataPelajaran::create');
        $routes->post('store',        'MataPelajaran::store');
        $routes->get('edit/(:num)',   'MataPelajaran::edit/$1');
        $routes->post('update/(:num)','MataPelajaran::update/$1');
        $routes->post('delete/(:num)','MataPelajaran::delete/$1');
    });

    // ---- KELAS ----
    $routes->group('kelas', ['filter' => 'auth:admin,guru'], function ($routes) {
        $routes->get('/',                   'Kelas::index');
        $routes->get('create',              'Kelas::create');
        $routes->post('store',              'Kelas::store');
        $routes->get('edit/(:num)',         'Kelas::edit/$1');
        $routes->post('update/(:num)',      'Kelas::update/$1');
        $routes->post('delete/(:num)',      'Kelas::delete/$1');
        $routes->get('detail/(:num)',       'Kelas::detail/$1');
        $routes->post('siswa/add',          'Kelas::addSiswa');
        $routes->post('siswa/remove',       'Kelas::removeSiswa');
    });

    // ---- MATERI ----
    $routes->group('materi', function ($routes) {
        $routes->get('/',                   'Materi::index');
        $routes->get('create',              'Materi::create');
        $routes->post('store',              'Materi::store');
        $routes->get('edit/(:num)',         'Materi::edit/$1');
        $routes->post('update/(:num)',      'Materi::update/$1');
        $routes->post('delete/(:num)',      'Materi::delete/$1');
        $routes->get('detail/(:num)',       'Materi::detail/$1');
        $routes->get('download/(:num)',     'Materi::download/$1');
    });

    // ---- TUGAS ----
    $routes->group('tugas', function ($routes) {
        $routes->get('/',                   'Tugas::index');
        $routes->get('create',              'Tugas::create');
        $routes->post('store',              'Tugas::store');
        $routes->get('edit/(:num)',         'Tugas::edit/$1');
        $routes->post('update/(:num)',      'Tugas::update/$1');
        $routes->post('delete/(:num)',      'Tugas::delete/$1');
        $routes->get('detail/(:num)',       'Tugas::detail/$1');
        // Pengumpulan tugas (siswa)
        $routes->post('kumpulkan/(:num)',   'Tugas::kumpulkan/$1');
        $routes->get('kumpulan/(:num)',     'Tugas::daftarKumpulan/$1');
        // Penilaian (guru)
        $routes->post('nilai/(:num)',       'Tugas::beriNilai/$1');
    });

    // ---- ABSENSI ----
    $routes->group('absensi', function ($routes) {
        $routes->get('/',                       'Absensi::index');
        $routes->post('buka',                   'Absensi::buka');
        $routes->post('tutup/(:num)',           'Absensi::tutup/$1');
        $routes->get('detail/(:num)',           'Absensi::detail/$1');
        $routes->post('hadir/(:num)',           'Absensi::hadir/$1');
        $routes->post('rekap',                  'Absensi::rekap');
        $routes->get('rekap/kelas/(:num)',      'Absensi::rekapKelas/$1');
    });

    // ---- UJIAN ----
    $routes->group('ujian', function ($routes) {
        $routes->get('/',                       'Ujian::index');
        $routes->get('create',                  'Ujian::create');
        $routes->post('store',                  'Ujian::store');
        $routes->get('edit/(:num)',             'Ujian::edit/$1');
        $routes->post('update/(:num)',          'Ujian::update/$1');
        $routes->post('delete/(:num)',          'Ujian::delete/$1');
        $routes->get('detail/(:num)',           'Ujian::detail/$1');
        // Soal
        $routes->get('soal/(:num)',             'Ujian::soal/$1');
        $routes->post('soal/store/(:num)',      'Ujian::storeSoal/$1');
        $routes->post('soal/delete/(:num)',     'Ujian::deleteSoal/$1');
        // Mulai ujian (siswa)
        $routes->get('mulai/(:num)',            'Ujian::mulai/$1');
        $routes->post('jawab/(:num)',           'Ujian::jawab/$1');
        $routes->post('selesai/(:num)',         'Ujian::selesai/$1');
        // Hasil
        $routes->get('hasil/(:num)',            'Ujian::hasil/$1');
        $routes->get('hasil/detail/(:num)',     'Ujian::hasilDetail/$1');
    });

    // ---- BANK SOAL ----
    $routes->group('banksoal', ['filter' => 'auth:admin,guru'], function ($routes) {
        $routes->get('/',                   'BankSoal::index');
        $routes->get('create',              'BankSoal::create');
        $routes->post('store',              'BankSoal::store');
        $routes->get('edit/(:num)',         'BankSoal::edit/$1');
        $routes->post('update/(:num)',      'BankSoal::update/$1');
        $routes->post('delete/(:num)',      'BankSoal::delete/$1');
    });

    // ---- NILAI (rekap) ----
    $routes->group('nilai', function ($routes) {
        $routes->get('/',                   'Nilai::index');
        $routes->get('kelas/(:num)',        'Nilai::kelas/$1');
        $routes->post('hitung/(:num)',      'Nilai::hitung/$1');
        $routes->get('transkrip/(:num)',    'Nilai::transkrip/$1');
        $routes->get('export/(:num)',       'Nilai::export/$1');
    });

    // ---- PENGUMUMAN ----
    $routes->group('pengumuman', function ($routes) {
        $routes->get('/',                   'Pengumuman::index');
        $routes->get('create',              'Pengumuman::create');
        $routes->post('store',              'Pengumuman::store');
        $routes->get('edit/(:num)',         'Pengumuman::edit/$1');
        $routes->post('update/(:num)',      'Pengumuman::update/$1');
        $routes->post('delete/(:num)',      'Pengumuman::delete/$1');
        $routes->get('detail/(:num)',       'Pengumuman::detail/$1');
    });

    // ---- LAPORAN ----
    $routes->group('laporan', ['filter' => 'auth:admin,guru'], function ($routes) {
        $routes->get('/',                   'Laporan::index');
        $routes->get('guru',                'Laporan::guru');
        $routes->get('siswa',               'Laporan::siswa');
        $routes->get('kelas',               'Laporan::kelas');
        $routes->get('nilai',               'Laporan::nilai');
        $routes->get('absensi',             'Laporan::absensi');
        $routes->get('export/(:segment)/(:segment)', 'Laporan::export/$1/$2');
    });

    // ---- NOTIFIKASI ----
    $routes->get('notifikasi',                  'Notifikasi::index');
    $routes->post('notifikasi/baca/(:num)',     'Notifikasi::baca/$1');
    $routes->post('notifikasi/baca-semua',      'Notifikasi::bacaSemua');
});
