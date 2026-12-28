<?php
class Auth
{
    public static function attempt(string $login, string $password): bool
    {
        $user = Database::one(
            'SELECT u.*, r.nama_role FROM user u JOIN role r ON r.id_role = u.id_role WHERE u.username = ? OR u.nik = ?',
            [$login, $login]
        );
        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id_user'],
            'username' => $user['username'],
            'nama' => $user['nama_lengkap'],
            'role' => strtolower($user['nama_role']),
            'role_label' => $user['nama_role'],
        ];
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? '';
    }

    public static function is(string ...$roles): bool
    {
        return in_array(self::role(), $roles, true);
    }
}
