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
        $sql = "SELECT u.*, t.name as tenant_name
                FROM users u
                LEFT JOIN tenants t ON u.tenant_id = t.id
                ORDER BY u.created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
