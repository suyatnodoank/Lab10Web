<?php
// Memusatkan pemeriksaan status login dan role.
// Class ini mengasumsikan session sudah dimulai oleh index.php.
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function hasRole($role)
    {
        return self::check() && (($_SESSION["user"]["role"] ?? "") === $role);
    }

    // Membuat session login. Password dan hash tidak disimpan ke session.
    public static function login(array $user)
    {
        session_regenerate_id(true); // mencegah session fixation
        $_SESSION["user"] = [
            "id"    => (int) $user["id"],
            "nama"  => $user["nama"],
            "email" => $user["email"],
            "role"  => $user["role"],
        ];
    }

    // Menghapus data session, cookie session, dan menghentikan session
    public static function logout()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), "",
                time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            setFlash('error', 'Silakan login terlebih dahulu.');
            redirect('auth/login');
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (!self::hasRole($role)) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
