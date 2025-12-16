<?php
require_once __DIR__ . '/../../src/Core/Database.php';
require_once __DIR__ . '/../../src/Core/Auth.php';
require_once __DIR__ . '/../../src/Core/MenuBuilder.php';

use Core\MenuBuilder;

$menuBuilder = new MenuBuilder();
$sidebarContent = $menuBuilder->renderSidebar();
?>

<!-- Sidebar Container -->
<aside class="fixed inset-y-0 left-0 bg-white border-r border-gray-100 w-64 h-screen z-30 flex flex-col transition-transform duration-300 ease-in-out transform -translate-x-full md:translate-x-0" id="sidebar">
    <!-- Brand / Logo -->
    <div class="h-20 flex items-center px-6 border-b border-gray-50">
        <a href="/" class="flex items-center gap-2 text-secondary font-serif font-bold text-xl">
            <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-purple-400 text-white">
                 <i class="ph ph-hexagon text-lg"></i>
            </div>
            KIT360º
        </a>
    </div>

    <!-- User Profile Dropdown (Simplified) -->
    <div class="p-4 border-b border-gray-50">
        <a href="/profile.php" class="flex items-center gap-3 p-2 rounded-lg bg-gray-50 border border-gray-100 cursor-pointer hover:bg-gray-100 transition-colors no-underline">
            <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center overflow-hidden">
                <?php
                    $user = \Core\Auth::user();
                    if ($user && $user->avatar) {
                        echo "<img src='{$user->avatar}' class='w-full h-full object-cover'>";
                    } else {
                        echo '<i class="ph ph-user text-gray-500"></i>';
                    }
                ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">
                    <?php echo $user ? $user->name : 'Usuário'; ?>
                </p>
                <p class="text-xs text-gray-500 truncate">
                    <?php echo $user ? $user->email : 'user@kit360.com'; ?>
                </p>
            </div>
            <i class="ph ph-gear text-gray-400"></i>
        </a>
    </div>

    <!-- Navigation -->
    <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu</p>
        <?php echo $sidebarContent; ?>
    </div>

    <!-- Footer / Logout -->
    <div class="p-4 border-t border-gray-50">
        <a href="/logout.php" class="sidebar-link text-red-500 hover:bg-red-50 hover:text-red-600">
            <i class="ph ph-sign-out text-xl"></i>
            <span>Sair</span>
        </a>
    </div>
</aside>

<!-- Mobile Overlay -->
<div class="fixed inset-0 bg-gray-900 bg-opacity-50 z-20 hidden" id="sidebar-overlay"></div>
