<?php
require_once __DIR__ . '/../../../src/Core/Auth.php';
require_once __DIR__ . '/../../../src/Core/Database.php';
require_once __DIR__ . '/../../../src/Modules/Admin/UserManager.php';

use Modules\Admin\UserManager;

if (!\Core\Auth::check() || !\Core\Auth::isSuperAdmin()) {
    header('Location: /login.php');
    exit;
}

$manager = new UserManager();
$users = $manager->getAllUsers();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários - Admin</title>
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
                <h1 class="text-3xl font-serif font-bold text-secondary">Gerenciar Usuários</h1>
                <p class="text-gray-500">Controle de acesso e permissões.</p>
            </div>
            <button class="btn-primary">
                <i class="ph ph-plus mr-2"></i> Novo Usuário
            </button>
        </div>

        <div class="card-glass overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                            <th class="p-4">Usuário</th>
                            <th class="p-4">Empresa (Tenant)</th>
                            <th class="p-4">Role</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Nenhum usuário encontrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($users as $user): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
                                            <?php if($user['avatar']): ?>
                                                <img src="<?php echo $user['avatar']; ?>" alt="" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <i class="ph ph-user text-gray-500 text-lg"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900"><?php echo $user['name']; ?></p>
                                            <p class="text-xs text-gray-500"><?php echo $user['email']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-gray-600">
                                    <?php echo $user['tenant_name'] ?: '<span class="italic text-gray-400">Global System</span>'; ?>
                                </td>
                                <td class="p-4">
                                    <?php if($user['is_super_admin']): ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            Super Admin
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            User
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-xs font-medium text-green-700 bg-green-50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Ativo
                                    </span>
                                </td>
                                <td class="p-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button class="btn-outline text-xs py-1 px-3" title="Logar como este usuário">
                                            <i class="ph ph-mask-happy text-lg mr-1"></i> Impersonate
                                        </button>
                                        <button class="text-gray-400 hover:text-primary transition-colors p-2">
                                            <i class="ph ph-pencil-simple text-lg"></i>
                                        </button>
                                    </div>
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
