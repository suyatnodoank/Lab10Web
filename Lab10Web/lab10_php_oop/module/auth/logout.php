<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Logout mengubah state, jadi hanya diterima lewat POST dengan token CSRF.
// Membuka URL ini langsung (GET) tidak mengeluarkan pengguna.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfValid()) {
    redirect(Auth::check() ? 'dashboard/index' : 'auth/login');
}

Auth::logout();

// Mulai session baru (kosong) hanya untuk membawa pesan notifikasi
session_start();
session_regenerate_id(true);
setFlash('success', 'Anda telah logout.');
redirect('auth/login');
