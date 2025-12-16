<?php
require_once __DIR__ . '/../../../src/Core/Auth.php';
require_once __DIR__ . '/../../../src/Core/Database.php';
require_once __DIR__ . '/../../../src/Modules/Admin/MenuManager.php';

use Modules\Admin\MenuManager;

if (!\Core\Auth::check() || !\Core\Auth::isSuperAdmin()) {
    header('Location: /login.php');
    exit;
}

$manager = new MenuManager();
$menus = $manager->getAllMenus();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Menus - Admin</title>
    <!-- Fonts, Tailwind, Icons (Shared) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair Display:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5A16F2',
                        secondary: '#1e0a3c',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="/css/main.css">
</head>
<body class="bg-body font-sans text-gray-700">

    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <main class="md:ml-64 p-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-serif font-bold text-secondary">Gerenciar Menus</h1>
                <p class="text-gray-500">Configure a navegação do sistema.</p>
            </div>
            <a href="/admin/menus/create.php" class="btn-primary no-underline text-white">
                <i class="ph ph-plus mr-2"></i> Novo Menu
            </a>
        </div>

        <div class="card-glass overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                            <th class="p-4">Ícone</th>
                            <th class="p-4">Label</th>
                            <th class="p-4">Rota</th>
                            <th class="p-4">Permissão</th>
                            <th class="p-4">Módulo</th>
                            <th class="p-4">Ordem</th>
                            <th class="p-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($menus)): ?>
                            <tr>
                                <td colspan="6" class="p-4 text-center text-gray-500">Nenhum menu encontrado (ou banco de dados desconectado).</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($menus as $menu): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-4">
                                    <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                                        <i class="ph ph-<?php echo $menu['icon']; ?>"></i>
                                    </div>
                                </td>
                                <td class="p-4 font-medium text-gray-900"><?php echo $menu['label']; ?></td>
                                <td class="p-4 text-gray-500 font-mono text-xs"><?php echo $menu['route']; ?></td>
                                <td class="p-4 text-gray-500 text-xs"><?php echo $menu['permission_key'] ?? '-'; ?></td>
                                <td class="p-4">
                                    <?php if($menu['module_name']): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold text-white"
                                              style="background-color: <?php echo $menu['module_color']; ?>;">
                                            <?php echo $menu['module_name']; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold bg-gray-200 text-gray-600">
                                            Global
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-gray-500"><?php echo $menu['order']; ?></td>
                                <td class="p-4 text-right">
                                    <button class="text-gray-400 hover:text-primary transition-colors">
                                        <i class="ph ph-pencil-simple text-lg"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
