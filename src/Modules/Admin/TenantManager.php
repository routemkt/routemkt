<?php

namespace Modules\Admin;

use Core\Database;
use PDO;

class TenantManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAllTenants() {
        if (!$this->db) return [];
        $sql = "SELECT t.*,
                (SELECT GROUP_CONCAT(sm.color_hex SEPARATOR ',')
                 FROM tenant_modules tm
                 JOIN sys_modules sm ON tm.module_id = sm.id
                 WHERE tm.tenant_id = t.id AND tm.status = 'active' AND (tm.expires_at IS NULL OR tm.expires_at > NOW())) as active_kits
                FROM tenants t
                ORDER BY t.created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTenant($id) {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM tenants WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createTenant($data) {
        if (!$this->db) return false;

        try {
            $this->db->beginTransaction();

            // Insert Tenant
            $stmt = $this->db->prepare("INSERT INTO tenants (name, cnpj, logo, status) VALUES (:name, :cnpj, :logo, :status)");
            $stmt->execute([
                'name' => $data['name'],
                'cnpj' => $data['cnpj'],
                'logo' => $data['logo'] ?? null,
                'status' => $data['status'] ?? 'active'
            ]);
            $tenantId = $this->db->lastInsertId();

            // Handle Modules
            if (!empty($data['modules'])) {
                $this->syncModules($tenantId, $data['modules']);
            }

            $this->db->commit();
            return $tenantId;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function updateTenant($id, $data) {
        if (!$this->db) return false;

        try {
            $this->db->beginTransaction();

            $sql = "UPDATE tenants SET name = :name, cnpj = :cnpj, status = :status";
            $params = [
                'name' => $data['name'],
                'cnpj' => $data['cnpj'],
                'status' => $data['status'],
                'id' => $id
            ];

            if (!empty($data['logo'])) {
                $sql .= ", logo = :logo";
                $params['logo'] = $data['logo'];
            }

            $sql .= " WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            // Handle Modules
            if (isset($data['modules'])) {
                // First, deactivate all or remove? Requirement says "Manage licenses".
                // Better approach: clear all and re-insert or update.
                // For simplicity in this CRUD: Delete all and re-insert is easiest, but destroys history.
                // Better: Check existing.
                // Let's go with a simpler "Delete all for this tenant and re-insert" for the Prototype phase as it's robust enough for "Phase 2".
                $this->db->prepare("DELETE FROM tenant_modules WHERE tenant_id = :id")->execute(['id' => $id]);
                $this->syncModules($id, $data['modules']);
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    private function syncModules($tenantId, $modules) {
        $stmt = $this->db->prepare("INSERT INTO tenant_modules (tenant_id, module_id, status, expires_at) VALUES (:tid, :mid, 'active', :exp)");
        foreach ($modules as $moduleId => $props) {
            if (isset($props['active']) && $props['active'] == '1') {
                $expiresAt = !empty($props['expires_at']) ? $props['expires_at'] : null;
                $stmt->execute([
                    'tid' => $tenantId,
                    'mid' => $moduleId,
                    'exp' => $expiresAt
                ]);
            }
        }
    }

    public function getTenantModules($tenantId) {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT module_id, expires_at FROM tenant_modules WHERE tenant_id = :id AND status = 'active'");
        $stmt->execute(['id' => $tenantId]);
        return $stmt->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
    }
}
