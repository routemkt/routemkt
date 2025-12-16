<?php

namespace Modules\Admin;

use Core\Database;
use PDO;

class UserManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllUsers() {
        if (!$this->db) return [];
        // Joining with tenants to get Company name
        // Also get Role name (assuming single role for MVP simplicity, or group concat)
        $sql = "SELECT u.*, t.name as tenant_name, r.name as role_name
                FROM users u
                LEFT JOIN tenants t ON u.tenant_id = t.id
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                LEFT JOIN roles r ON ur.role_id = r.id
                ORDER BY u.created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUser($id) {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Get Role ID
            $stmtRole = $this->db->prepare("SELECT role_id FROM user_roles WHERE user_id = :id LIMIT 1");
            $stmtRole->execute(['id' => $id]);
            $user['role_id'] = $stmtRole->fetchColumn();
        }
        return $user;
    }

    public function getAllRoles() {
        if (!$this->db) return [];
        // For simplicity, fetching all global roles or roles relevant to the context.
        // Assuming global roles for now or roles that can be assigned.
        return $this->db->query("SELECT * FROM roles ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createUser($data) {
        if (!$this->db) return false;

        // Check email uniqueness
        if ($this->emailExists($data['email'])) {
            return 'email_exists';
        }

        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO users (tenant_id, name, email, password, avatar, is_super_admin) VALUES (:tenant_id, :name, :email, :password, :avatar, :is_super_admin)";
            $stmt = $this->db->prepare($sql);

            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

            $stmt->execute([
                'tenant_id' => !empty($data['tenant_id']) ? $data['tenant_id'] : null,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $hashedPassword,
                'avatar' => $data['avatar'] ?? null,
                'is_super_admin' => isset($data['is_super_admin']) ? 1 : 0
            ]);

            $userId = $this->db->lastInsertId();

            // Assign Role
            if (!empty($data['role_id'])) {
                $stmtRole = $this->db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (:uid, :rid)");
                $stmtRole->execute(['uid' => $userId, 'rid' => $data['role_id']]);
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function updateUser($id, $data) {
        if (!$this->db) return false;

        $currentUser = $this->getUser($id);
        if ($currentUser['email'] !== $data['email'] && $this->emailExists($data['email'])) {
            return 'email_exists';
        }

        try {
            $this->db->beginTransaction();

            $sql = "UPDATE users SET tenant_id = :tenant_id, name = :name, email = :email, is_super_admin = :is_super_admin";
            $params = [
                'tenant_id' => !empty($data['tenant_id']) ? $data['tenant_id'] : null,
                'name' => $data['name'],
                'email' => $data['email'],
                'is_super_admin' => isset($data['is_super_admin']) ? 1 : 0,
                'id' => $id
            ];

            if (!empty($data['password'])) {
                $sql .= ", password = :password";
                $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            if (!empty($data['avatar'])) {
                $sql .= ", avatar = :avatar";
                $params['avatar'] = $data['avatar'];
            }

            $sql .= " WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            // Update Role (Delete and Re-insert for simplicity)
            $this->db->prepare("DELETE FROM user_roles WHERE user_id = :id")->execute(['id' => $id]);
            if (!empty($data['role_id'])) {
                $stmtRole = $this->db->prepare("INSERT INTO user_roles (user_id, role_id) VALUES (:uid, :rid)");
                $stmtRole->execute(['uid' => $id, 'rid' => $data['role_id']]);
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function emailExists($email) {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetchColumn() > 0;
    }
}
