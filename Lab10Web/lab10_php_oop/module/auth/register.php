<?php
defined('APP_RUNNING') or exit('Akses langsung tidak diizinkan.');

// Pengguna yang sudah login tidak perlu registrasi lagi
if (Auth::check()) {
    redirect('dashboard/index');
}

$pageTitle = 'Registrasi';
$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
    $email      = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password   = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';

    if (!csrfValid()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        if ($nama === '' || mb_strlen($nama) > 100) {
            $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors[] = 'Email harus valid (maksimal 120 karakter).';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        } elseif (strlen($password) > 72) {
            // bcrypt hanya memproses 72 byte pertama
            $errors[] = 'Password maksimal 72 karakter.';
        } elseif (!hash_equals($password, $konfirmasi)) {
            $errors[] = 'Konfirmasi password tidak sama.';
        }

        if (!$errors) {
            try {
                if ($db->findUserByEmail($email)) {
                    $errors[] = 'Email sudah terdaftar.';
                } else {
                    // Password asli tidak pernah disimpan, hanya hash-nya
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $db->registerUser($nama, $email, $hash);
                    setFlash('success', 'Registrasi berhasil. Silakan login.');
                    redirect('auth/login');
                }
            } catch (Throwable $ex) {
                error_log($ex->getMessage());
                // Kode 1062 = duplicate entry (email sudah ada, mis. dua request bersamaan)
                $errors[] = ($ex instanceof mysqli_sql_exception && $ex->getCode() === 1062)
                    ? 'Email sudah terdaftar.'
                    : 'Terjadi kesalahan pada proses registrasi.';
            }
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?= renderErrors($errors) ?>
<form method="post" action="<?= e(url('auth/register')) ?>" class="form-auth">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>

    <label for="konfirmasi">Konfirmasi Password</label>
    <input type="password" id="konfirmasi" name="konfirmasi" minlength="8" required>

    <button type="submit">Daftar</button>
</form>
<p><a href="<?= e(url('auth/login')) ?>">Sudah punya akun? Login</a></p>
