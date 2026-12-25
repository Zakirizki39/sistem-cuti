<?php

/**
 * Class Auth
 * Mengelola sesi login dan pembatasan akses berdasarkan role.
 */
class Auth
{
    public static function login(string $email, string $password): bool
    {
        $user = (new Karyawan())->login($email, $password);
        if ($user === null) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function cekLogin(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    public static function role(): string
    {
        return $_SESSION['user']['role'] ?? '';
    }

    /** Wajib login; jika belum, diarahkan ke halaman login. */
    public static function wajibLogin(): void
    {
        if (!self::cekLogin()) {
            redirect('login.php');
        }
    }

    /** Wajib login dengan salah satu role yang diizinkan. */
    public static function cekRole(array $rolesDiizinkan): void
    {
        self::wajibLogin();
        if (!in_array(self::role(), $rolesDiizinkan, true)) {
            http_response_code(403);
            exit('Akses ditolak: Anda tidak memiliki izin untuk halaman ini.');
        }
    }
}
