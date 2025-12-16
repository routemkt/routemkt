<?php
require_once __DIR__ . '/../../../src/Core/Auth.php';
require_once __DIR__ . '/../../../src/Core/Database.php';
require_once __DIR__ . '/../../../src/Modules/Admin/TenantManager.php';

use Modules\Admin\TenantManager;

if (!\Core\Auth::check() || !\Core\Auth::isSuperAdmin()) {
    header('Location: /login.php');
    exit;
}

$manager = new TenantManager();
$tenants = $manager->getAllTenants();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Empresas - Admin</title>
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
                <h1 class="text-3xl font-serif font-bold text-secondary">Empresas (Tenants)</h1>
                <p class="text-gray-500">Gerencie clientes e suas licenças.</p>
            </div>
            <a href="/admin/tenants/form.php" class="btn-primary no-underline text-white">
                <i class="ph ph-plus mr-2"></i> Nova Empresa
            </a>
        </div>

        <div class="card-glass overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50 text-xs uppercase text-gray-500 font-semibold tracking-wider">
                            <th class="p-4">Empresa</th>
                            <th class="p-4">CNPJ</th>
                            <th class="p-4">Kits Ativos</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (empty($tenants)): ?>
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500">Nenhuma empresa encontrada.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($tenants as $tenant): ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center overflow-hidden border border-gray-200">
                                            <?php if($tenant['logo']): ?>
                                                <img src="<?php echo $tenant['logo']; ?>" alt="" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <i class="ph ph-buildings text-gray-400 text-xl"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900"><?php echo $tenant['name']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-gray-600 font-mono text-xs">
                                    <?php echo $tenant['cnpj']; ?>
                                </td>
                                <td class="p-4">
                                    <div class="flex gap-1">
                                        <?php
                                            if ($tenant['active_kits']) {
                                                $colors = explode(',', $tenant['active_kits']);
                                                foreach($colors as $color) {
                                                    echo "<span class=\"w-3 h-3 rounded-full\" style=\"background-color: {$color};\" title=\"Kit Ativo\"></span>";
                                                }
                                            } else {
                                                echo "<span class=\"text-xs text-gray-400\">Sem kits</span>";
                                            }
                                        ?>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <?php if($tenant['status'] === 'active'): ?>
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-xs font-medium text-green-700 bg-green-50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Ativo
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded text-xs font-medium text-red-700 bg-red-50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Inativo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="/admin/tenants/form.php?id=<?php echo $tenant['id']; ?>" class="text-gray-400 hover:text-primary transition-colors">
                                        <i class="ph ph-pencil-simple text-lg"></i>
                                    </a>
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
