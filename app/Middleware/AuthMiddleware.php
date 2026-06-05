<?php

namespace App\Middleware;

use App\Core\Auth;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (!Auth::check()) {
            header('Location: /login');
            exit;
        }
    }

    public static function admin(): void
    {
        self::handle();
        if (!Auth::isAdmin()) {
            $_SESSION['flash']['error'] = 'Acesso restrito a administradores.';
            header('Location: /dashboard');
            exit;
        }
    }

    public static function gerente(): void
    {
        self::handle();
        if (!Auth::isGerente()) {
            $_SESSION['flash']['error'] = 'Acesso negado.';
            header('Location: /dashboard');
            exit;
        }
    }

    public static function api(): array
    {
        $token   = Auth::getTokenFromRequest();
        $payload = $token ? Auth::validateToken($token) : null;

        if (!$payload) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Não autenticado.']);
            exit;
        }

        return $payload;
    }
}
