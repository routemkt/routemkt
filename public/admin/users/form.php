<?php
require_once __DIR__ . '/../../../src/Core/Auth.php';
require_once __DIR__ . '/../../../src/Core/Database.php';
require_once __DIR__ . '/../../../src/Modules/Admin/UserManager.php';
require_once __DIR__ . '/../../../src/Modules/Admin/TenantManager.php';

use Modules\Admin\UserManager;
use Modules\Admin\TenantManager;

if (!\Core\Auth::check() || !\Core\Auth::isSuperAdmin()) {
    header('Location: /login.php');
    exit;
}

$userManager = new UserManager();
$tenantManager = new TenantManager();

$tenants = $tenantManager->getAllTenants();
$roles = $userManager->getAllRoles(); // Fetch roles
$user = null;

if (isset($_GET['id'])) {
    $user = $userManager->getUser($_GET['id']);
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;

    // Validate password if new
    if (!$user && empty($data['password'])) {
        $error = "Senha é obrigatória para novos usuários.";
    } else {
        $result = $user ? $userManager->updateUser($_GET['id'], $data) : $userManager->createUser($data);

        if ($result === 'email_exists') {
            $error = "Este e-mail já está em uso.";
        } elseif ($result) {
            header('Location: /admin/users/index.php');
            exit;
        } else {
            $error = "Erro ao salvar usuário.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $user ? 'Editar' : 'Novo'; ?> Usuário - Admin</title>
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
        <div class="max-w-2xl mx-auto">
            <div class="mb-8">
                <a href="/admin/users/index.php" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1 mb-2">
                    <i class="ph ph-arrow-left"></i> Voltar para Usuários
                </a>
                <h1 class="text-3xl font-serif font-bold text-secondary"><?php echo $user ? 'Editar Usuário' : 'Novo Usuário'; ?></h1>
            </div>

            <div class="card-glass p-8">
                <?php if($error): ?>
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 border border-red-100">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 gap-6">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                            <input type="text" name="name" class="form-input" value="<?php echo $user['name'] ?? ''; ?>" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                            <input type="email" name="email" class="form-input" value="<?php echo $user['email'] ?? ''; ?>" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Senha <?php echo $user ? '(Deixe em branco para manter)' : ''; ?></label>
                            <input type="password" name="password" class="form-input" <?php echo $user ? '' : 'required'; ?>>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Empresa (Tenant)</label>
                            <select name="tenant_id" class="form-input">
                                <option value="">-- Nenhuma (Global Admin) --</option>
                                <?php foreach($tenants as $t): ?>
                                    <option value="<?php echo $t['id']; ?>" <?php echo ($user && $user['tenant_id'] == $t['id']) ? 'selected' : ''; ?>>
                                        <?php echo $t['name']; ?> (<?php echo $t['cnpj']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Selecione "Nenhuma" apenas para Super Admins do sistema.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Permissão / Role</label>
                            <select name="role_id" class="form-input">
                                <option value="">-- Selecione uma Role --</option>
                                <?php foreach($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>" <?php echo ($user && isset($user['role_id']) && $user['role_id'] == $role['id']) ? 'selected' : ''; ?>>
                                        <?php echo $role['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="flex items-center gap-3 p-4 bg-purple-50 rounded-lg border border-purple-100">
                            <input type="checkbox" name="is_super_admin" id="is_super_admin" class="w-5 h-5 text-primary rounded focus:ring-primary"
                                   <?php echo ($user && $user['is_super_admin']) ? 'checked' : ''; ?>>
                            <label for="is_super_admin" class="text-sm font-medium text-purple-900 cursor-pointer">
                                Usuário é SuperAdmin?
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-3">
                        <a href="/admin/users/index.php" class="btn-outline no-underline">Cancelar</a>
                        <button type="submit" class="btn-primary">
                            Salvar Usuário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
