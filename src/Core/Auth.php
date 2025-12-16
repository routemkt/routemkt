<?php

namespace Core;

use PDO;

class Auth {

    public static function check() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (self::check()) {
            return (object) [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'email' => $_SESSION['user_email'],
                'tenant_id' => $_SESSION['tenant_id'],
                'avatar' => $_SESSION['user_avatar'] ?? null,
                'is_super_admin' => $_SESSION['is_super_admin'] ?? 0
            ];
        }
        return null;
    }

    public static function login($email, $password) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $db = Database::getInstance()->getConnection();
        if (!$db) return false;

        try {
            // Fetch user
            $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {

                // Check Tenant Status if user belongs to a tenant and is not super admin
                if ($user['tenant_id'] && !$user['is_super_admin']) {
                    $stmtTenant = $db->prepare("SELECT status FROM tenants WHERE id = :id");
                    $stmtTenant->execute(['id' => $user['tenant_id']]);
                    $tenant = $stmtTenant->fetch(PDO::FETCH_ASSOC);

                    if (!$tenant || $tenant['status'] !== 'active') {
                        // Tenant inactive or suspended
                        return 'tenant_inactive';
                    }
                }

                // Set Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['tenant_id'] = $user['tenant_id']; // Can be null for global super admins? Or they belong to a main tenant? Schema says nullable.
                $_SESSION['user_avatar'] = $user['avatar'];
                $_SESSION['is_super_admin'] = $user['is_super_admin'];

                return true;
            }
        } catch (\PDOException $e) {
            return false;
        }

        return false;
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

    public static function isSuperAdmin() {
        $user = self::user();
        return $user ? (bool)$user->is_super_admin : false;
    }

    public static function hasModule($slug) {
        if (self::isSuperAdmin()) return true; // Super Admin has access to everything? Or should we still check? Usually SuperAdmin bypasses.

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
