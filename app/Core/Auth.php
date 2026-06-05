<?php

namespace App\Core;

use Firebase\JWT\JWT as FirebaseJWT;
use Firebase\JWT\Key;

class Auth
{
    private static string $algo = 'HS256';

    // -------------------------------------------------------------------------
    // Sessão
    // -------------------------------------------------------------------------

    public static function login(array $user): void
    {
        $_SESSION['user']        = $user;
        $_SESSION['empresa_id']  = $user['empresa_id'];
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user_role']   = $user['perfil'];
        $_SESSION['tema']        = $user['tema'] ?? 'light';
        session_regenerate_id(true);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function empresaId(): ?int
    {
        return isset($_SESSION['empresa_id']) ? (int) $_SESSION['empresa_id'] : null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }

    public static function hasRole(string|array $roles): bool
    {
        $role = self::role();
        if (is_string($roles)) {
            return $role === $roles;
        }
        return in_array($role, $roles, true);
    }

    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }

    public static function isGerente(): bool
    {
        return self::hasRole(['admin', 'gerente']);
    }

    public static function tema(): string
    {
        return $_SESSION['tema'] ?? 'light';
    }

    // -------------------------------------------------------------------------
    // JWT
    // -------------------------------------------------------------------------

    public static function generateToken(array $payload): string
    {
        $secret = $_ENV['JWT_SECRET'] ?? 'default_secret_change_me';
        $exp    = (int) ($_ENV['JWT_EXPIRATION'] ?? 86400);

        $payload['iat'] = time();
        $payload['exp'] = time() + $exp;

        return FirebaseJWT::encode($payload, $secret, self::$algo);
    }

    public static function validateToken(string $token): ?array
    {
        try {
            $secret  = $_ENV['JWT_SECRET'] ?? 'default_secret_change_me';
            $decoded = FirebaseJWT::decode($token, new Key($secret, self::$algo));
            return (array) $decoded;
        } catch (\Exception) {
            return null;
        }
    }

    public static function getTokenFromRequest(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/^Bearer\s+(.+)$/i', $header, $matches)) {
            return $matches[1];
        }
        return null;
    }
}
