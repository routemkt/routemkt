<?php

namespace Core;

use PDO;

class MenuBuilder {
    private $db;
    private $tenantId;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->tenantId = Auth::tenantId();
    }

    public function renderSidebar() {
        // If DB is not connected (in this sandbox), return a static mock menu for visualization
        if (!$this->db) {
            return $this->renderMockMenu();
        }

        // 1. Fetch available modules for this tenant
        // Active modules: tenant_modules where status='active' and (expires_at > now or null)
        $activeModules = [];
        try {
            $stmt = $this->db->prepare("
                SELECT m.id, m.color_hex
                FROM sys_modules m
                JOIN tenant_modules tm ON m.id = tm.module_id
                WHERE tm.tenant_id = :tenant_id
                AND tm.status = 'active'
                AND (tm.expires_at IS NULL OR tm.expires_at > NOW())
            ");
            $stmt->execute(['tenant_id' => $this->tenantId]);
            $activeModules = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => color_hex
        } catch (\Exception $e) {
            // Handle error
            return "<!-- Error loading menu -->";
        }

        // 2. Fetch all menus
        // Only fetch menus where module_id is NULL (global) OR module_id is in activeModules
        $sql = "SELECT * FROM sys_menus WHERE (module_id IS NULL";

        if (!empty($activeModules)) {
            $moduleIds = implode(',', array_keys($activeModules));
            $sql .= " OR module_id IN ($moduleIds)";
        }
        $sql .= ") ORDER BY `order` ASC";

        try {
            $stmt = $this->db->query($sql);
            $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
             return "<!-- Error loading menu items -->";
        }

        // 3. Build Tree
        $tree = $this->buildTree($menus);

        // 4. Render HTML
        return $this->generateHtml($tree, $activeModules);
    }

    private function buildTree(array $elements, $parentId = null) {
        $branch = array();
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }
        return $branch;
    }

    private function generateHtml($items, $activeModules) {
        $html = '<nav class="space-y-1">';

        $currentUri = $_SERVER['REQUEST_URI'] ?? '/';

        foreach ($items as $item) {
            $hasChildren = !empty($item['children']);
            $isActive = ($item['route'] !== '#' && strpos($currentUri, $item['route']) === 0);

            // Determine Color
            $iconStyle = '';
            $hoverStyle = '';
            $moduleColor = null;

            if ($item['module_id'] && isset($activeModules[$item['module_id']])) {
                $moduleColor = $activeModules[$item['module_id']];
                // Apply color to icon
                $iconStyle = "style=\"color: {$moduleColor};\"";
                // For hover, we might need dynamic CSS classes or inline styles.
                // Since hover requires pseudo-classes which inline styles don't support easily without !important or JS,
                // we will rely on the sidebar-link class and maybe add a border-left indicator
            }

            $activeClass = $isActive ? 'bg-gray-100 text-gray-900' : '';

            $html .= "<a href=\"{$item['route']}\" class=\"sidebar-link {$activeClass} group\">";

            if ($item['icon']) {
                // Using Phosphor Icons (<i> tag)
                // If it's a module item, use its specific color, otherwise default
                $colorClass = $moduleColor ? '' : 'text-gray-400 group-hover:text-gray-500';
                $html .= "<i class=\"ph ph-{$item['icon']} text-xl {$colorClass}\" {$iconStyle}></i>";
            }

            $html .= "<span class=\"truncate\">{$item['label']}</span>";
            $html .= "</a>";

            if ($hasChildren) {
                $html .= "<div class=\"pl-4\">";
                $html .= $this->generateHtml($item['children'], $activeModules);
                $html .= "</div>";
            }
        }

        $html .= '</nav>';
        return $html;
    }

    // Mock menu for when DB is not available
    private function renderMockMenu() {
        $mockData = [
            ['label' => 'Dashboard', 'route' => '/dashboard', 'icon' => 'squares-four', 'color' => null],
            ['label' => 'Campanhas', 'route' => '/campanhas', 'icon' => 'megaphone', 'color' => '#10B981'], // Green
            ['label' => 'Produtos', 'route' => '/produtos', 'icon' => 'package', 'color' => '#F97316'], // Orange
            ['label' => 'Design', 'route' => '/design', 'icon' => 'paint-brush', 'color' => '#06B6D4'], // Cyan
            ['label' => 'Mídia', 'route' => '/midia', 'icon' => 'image', 'color' => '#D946EF'], // Magenta
            ['label' => 'Configurações', 'route' => '/settings', 'icon' => 'gear', 'color' => null],
        ];

        $html = '<nav class="space-y-1">';
        foreach ($mockData as $item) {
            $iconStyle = $item['color'] ? "style=\"color: {$item['color']};\"" : '';
            $iconClass = $item['color'] ? '' : 'text-gray-500';

            $html .= "<a href=\"{$item['route']}\" class=\"sidebar-link group\">";
            $html .= "<i class=\"ph ph-{$item['icon']} text-xl {$iconClass}\" {$iconStyle}></i>";
            $html .= "<span class=\"truncate\">{$item['label']}</span>";
            $html .= "</a>";
        }
        $html .= '</nav>';
        return $html;
    }
}
