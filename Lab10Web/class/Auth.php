<?php
declare(strict_types=1);

class Auth
{
    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? null) === 'admin';
    }

    public static function csrfField(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::csrfToken()) . '">';
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(): bool
    {
        return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
    }

    public static function register(string $name, string $email, string $password): ?string
    {
        $name = trim($name);
        $email = trim($email);

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Nama dan alamat email yang valid wajib diisi.';
        }
        if (strlen($password) < 8) {
            return 'Kata sandi harus terdiri dari minimal 8 karakter.';
        }

        try {
            $statement = Database::connection()->prepare(
                'INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, :role)'
            );
            $statement->execute([
                'nama' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'user',
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return 'Email tersebut sudah terdaftar.';
            }
            throw $exception;
        }

        return null;
    }

    public static function login(string $email, string $password): bool
    {
        $statement = Database::connection()->prepare(
            'SELECT id, nama, email, password, role FROM users WHERE email = :email LIMIT 1'
        );
        $statement->execute(['email' => trim($email)]);
        $user = $statement->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;

        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parameters = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $parameters['path'], $parameters['domain'], $parameters['secure'], $parameters['httponly']);
        }
        session_destroy();
    }
}
