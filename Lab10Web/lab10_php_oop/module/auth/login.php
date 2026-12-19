<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

if (Auth::check()) {
    redirect('dashboard/index');
}

$pageTitle = 'Login';
$pesan = '';
$email = '';

// Hash tiruan: password_verify tetap dijalankan walau email tidak ditemukan,
// agar waktu proses tidak membedakan email terdaftar dan tidak terdaftar.
$hashTiruan = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!csrfValid()) {
        $pesan = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        try {
            $user  = $db->findUserByEmail($email);
            $valid = password_verify($password, $user['password_hash'] ?? $hashTiruan);

            if ($user && $valid) {
                Auth::login($user);
                setFlash('success', 'Login berhasil. Selamat datang, ' . $user['nama'] . '.');
                redirect('dashboard/index');
            }
            // Pesan umum: tidak membocorkan apakah email terdaftar
            $pesan = 'Email atau password tidak sesuai.';
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = 'Terjadi kesalahan saat login.';
        }
    }
}
?>
<h2>Login</h2>
<?= renderErrors($pesan !== '' ? [$pesan] : []) ?>
<form method="post" action="<?= e(url('auth/login')) ?>" class="form-auth">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>
<p><a href="<?= e(url('auth/register')) ?>">Belum punya akun? Registrasi</a></p>
