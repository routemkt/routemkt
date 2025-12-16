<?php
require_once __DIR__ . '/../../src/Core/Auth.php';
require_once __DIR__ . '/../../src/Core/Database.php';

if (!\Core\Auth::check() || !\Core\Auth::isSuperAdmin()) {
    header('Location: /login.php');
    exit;
}

// Simple stats for Admin Dashboard
$db = \Core\Database::getInstance()->getConnection();
$stats = [
    'tenants' => 0,
    'users' => 0,
    'active_tenants' => 0
];

if ($db) {
    $stats['tenants'] = $db->query("SELECT COUNT(*) FROM tenants")->fetchColumn();
    $stats['users'] = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['active_tenants'] = $db->query("SELECT COUNT(*) FROM tenants WHERE status = 'active'")->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuperAdmin Dashboard - KIT360º</title>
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

    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="md:ml-64 p-8">
        <header class="mb-8">
            <h1 class="text-3xl font-serif font-bold text-secondary mb-2">Visão Geral do Sistema</h1>
            <p class="text-gray-500">Bem-vindo à área administrativa, <?php echo \Core\Auth::user()->name; ?>.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card-glass p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium uppercase">Empresas</p>
                    <p class="text-3xl font-bold text-gray-900"><?php echo $stats['tenants']; ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl">
                    <i class="ph ph-buildings"></i>
                </div>
            </div>

            <div class="card-glass p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium uppercase">Ativas</p>
                    <p class="text-3xl font-bold text-green-600"><?php echo $stats['active_tenants']; ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-2xl">
                    <i class="ph ph-check-circle"></i>
                </div>
            </div>

            <div class="card-glass p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium uppercase">Usuários</p>
                    <p class="text-3xl font-bold text-gray-900"><?php echo $stats['users']; ?></p>
                </div>
                <div class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-2xl">
                    <i class="ph ph-users"></i>
                </div>
            </div>
        </div>

        <h3 class="text-lg font-serif font-bold text-secondary mb-4">Acesso Administrativo</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="/admin/tenants/index.php" class="card-glass p-4 hover:shadow-md transition-all flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                    <i class="ph ph-buildings text-xl"></i>
                </div>
                <span class="font-medium text-gray-800">Gerenciar Empresas</span>
            </a>
            <a href="/admin/users/index.php" class="card-glass p-4 hover:shadow-md transition-all flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                    <i class="ph ph-users-three text-xl"></i>
                </div>
                <span class="font-medium text-gray-800">Gerenciar Usuários</span>
            </a>
            <a href="/admin/menus/index.php" class="card-glass p-4 hover:shadow-md transition-all flex items-center gap-3">
                <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center text-gray-600">
                    <i class="ph ph-list text-xl"></i>
                </div>
                <span class="font-medium text-gray-800">Menus do Sistema</span>
            </a>
        </div>

    </main>
</body>
</html>
