<?php
require_once __DIR__ . '/../../../src/Core/Auth.php';
require_once __DIR__ . '/../../../src/Core/Database.php';
require_once __DIR__ . '/../../../src/Modules/Admin/TenantManager.php';
require_once __DIR__ . '/../../../src/Modules/Admin/MenuManager.php'; // Reuse to get module list

use Modules\Admin\TenantManager;
use Modules\Admin\MenuManager;

if (!\Core\Auth::check() || !\Core\Auth::isSuperAdmin()) {
    header('Location: /login.php');
    exit;
}

$tenantManager = new TenantManager();
$menuManager = new MenuManager(); // Reuse getAllModules

$modules = $menuManager->getAllModules();
$tenant = null;
$activeModules = [];

if (isset($_GET['id'])) {
    $tenant = $tenantManager->getTenant($_GET['id']);
    if ($tenant) {
        $activeModules = $tenantManager->getTenantModules($_GET['id']);
    }
}

$error = null;
$successMsg = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    // Basic file upload handling for prototype (logo)
    // Ideally use a Service for File Uploads
    $data['logo'] = $tenant['logo'] ?? null; // Keep existing if not changed logic needs real file handling. skipping for brevity in this step unless critical.

    // Process modules
    // Transform $_POST['modules'] which might be like ['mid' => 'on', 'mid_expires' => 'date']
    // into internal structure if needed. Or just construct clean array.
    // Let's assume input names: modules[id][active] and modules[id][expires_at]

    if (isset($_GET['id'])) {
        if ($tenantManager->updateTenant($_GET['id'], $data)) {
             header('Location: /admin/tenants/index.php');
             exit;
        } else {
            $error = "Erro ao atualizar empresa.";
        }
    } else {
        if ($tenantManager->createTenant($data)) {
            header('Location: /admin/tenants/index.php');
            exit;
        } else {
            $error = "Erro ao criar empresa.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $tenant ? 'Editar' : 'Nova'; ?> Empresa - Admin</title>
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
        <div class="max-w-4xl mx-auto">
            <div class="mb-8">
                <a href="/admin/tenants/index.php" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1 mb-2">
                    <i class="ph ph-arrow-left"></i> Voltar para Empresas
                </a>
                <h1 class="text-3xl font-serif font-bold text-secondary"><?php echo $tenant ? 'Editar Empresa' : 'Nova Empresa'; ?></h1>
            </div>

            <div class="card-glass p-8">
                <?php if($error): ?>
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 border border-red-100">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-8">

                    <!-- Section 1: Basic Info -->
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Dados Cadastrais</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nome da Empresa</label>
                                <input type="text" name="name" class="form-input" value="<?php echo $tenant['name'] ?? ''; ?>" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">CNPJ</label>
                                <input type="text" name="cnpj" class="form-input" value="<?php echo $tenant['cnpj'] ?? ''; ?>" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="form-input">
                                    <option value="active" <?php echo ($tenant['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Ativo</option>
                                    <option value="inactive" <?php echo ($tenant['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inativo</option>
                                    <option value="suspended" <?php echo ($tenant['status'] ?? '') === 'suspended' ? 'selected' : ''; ?>>Suspenso</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Logo URL (Temporário)</label>
                                <input type="text" name="logo" class="form-input" placeholder="http://..." value="<?php echo $tenant['logo'] ?? ''; ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Licenses -->
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Licenças (Kits Ativos)</h3>
                        <div class="space-y-4">
                            <?php foreach($modules as $mod):
                                $isActive = isset($activeModules[$mod['id']]);
                                $expiryDate = $isActive ? ($activeModules[$mod['id']]['expires_at'] ? date('Y-m-d', strtotime($activeModules[$mod['id']]['expires_at'])) : '') : '';
                            ?>
                            <div class="flex items-center p-4 border border-gray-100 rounded-lg bg-gray-50 hover:bg-white transition-colors">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="modules[<?php echo $mod['id']; ?>][active]" value="1"
                                           class="w-5 h-5 text-primary border-gray-300 rounded focus:ring-primary"
                                           <?php echo $isActive ? 'checked' : ''; ?>
                                           onchange="document.getElementById('exp_<?php echo $mod['id']; ?>').disabled = !this.checked">
                                </div>
                                <div class="ml-3 flex-1 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded flex items-center justify-center text-white text-lg" style="background-color: <?php echo $mod['color_hex']; ?>;">
                                            <i class="ph ph-<?php echo $mod['icon']; ?>"></i>
                                        </div>
                                        <label class="font-medium text-gray-700">
                                            <?php echo $mod['name']; ?>
                                        </label>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-500">Expira em:</span>
                                        <input type="date" id="exp_<?php echo $mod['id']; ?>" name="modules[<?php echo $mod['id']; ?>][expires_at]"
                                               class="form-input w-40 text-sm py-1"
                                               value="<?php echo $expiryDate; ?>"
                                               <?php echo !$isActive ? 'disabled' : ''; ?>>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-3">
                        <a href="/admin/tenants/index.php" class="btn-outline no-underline">Cancelar</a>
                        <button type="submit" class="btn-primary">
                            Salvar Empresa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
