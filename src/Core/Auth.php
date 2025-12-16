<?php

namespace Core;

class Auth {

    public static function check() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (self::check()) {
            // In a real app, fetch full user object from DB or return session data
            return (object) [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'] ?? 'User',
                'email' => $_SESSION['user_email'] ?? 'user@example.com',
                'tenant_id' => $_SESSION['tenant_id'] ?? 1,
                'avatar' => $_SESSION['user_avatar'] ?? null
            ];
        }
        return null;
    }

    public static function login($email, $password) {
        // Logic to verify user against DB
        // ...
        // For demo/prototype:
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = 'Demo User';
        $_SESSION['tenant_id'] = 1;
        return true;
    }

    public static function logout() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }

    // Helper to get tenant ID easily
    public static function tenantId() {
        $user = self::user();
        return $user ? $user->tenant_id : null;
    }
}
