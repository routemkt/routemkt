<?php

namespace Modules\Admin;

use Core\Database;
use PDO;

class MenuManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllMenus() {
        if (!$this->db) return [];
        $sql = "SELECT m.*, sm.name as module_name, sm.color_hex as module_color
                FROM sys_menus m
                LEFT JOIN sys_modules sm ON m.module_id = sm.id
                ORDER BY m.order ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllModules() {
        if (!$this->db) return [];
        return $this->db->query("SELECT * FROM sys_modules")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createMenu($data) {
        if (!$this->db) return false;

        $sql = "INSERT INTO sys_menus (label, route, icon, module_id, `order`) VALUES (:label, :route, :icon, :module_id, :order)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'label' => $data['label'],
            'route' => $data['route'],
            'icon' => $data['icon'],
            'module_id' => !empty($data['module_id']) ? $data['module_id'] : null,
            'order' => $data['order'] ?? 0
        ]);
    }
}
