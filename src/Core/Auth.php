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

    public static function hasModule($slug) {
        $tenantId = self::tenantId();
        if (!$tenantId) return false;

        $db = Database::getInstance()->getConnection();
        if (!$db) return false; // Fail safe

        try {
            $stmt = $db->prepare("
                SELECT COUNT(*)
                FROM tenant_modules tm
                JOIN sys_modules sm ON tm.module_id = sm.id
                WHERE tm.tenant_id = :tenant_id
                AND sm.slug = :slug
                AND tm.status = 'active'
                AND (tm.expires_at IS NULL OR tm.expires_at > NOW())
            ");
            $stmt->execute([
                'tenant_id' => $tenantId,
                'slug' => $slug
            ]);
            return $stmt->fetchColumn() > 0;
        } catch (\PDOException $e) {
            return false;
        }
    }
}
