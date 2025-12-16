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
$modules = $manager->getAllModules();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = $manager->createMenu($_POST);
    if ($success) {
        header('Location: /admin/menus/index.php');
        exit;
    } else {
        $error = "Erro ao salvar menu.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Menu - Admin</title>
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
                <a href="/admin/menus/index.php" class="text-sm text-gray-500 hover:text-primary flex items-center gap-1 mb-2">
                    <i class="ph ph-arrow-left"></i> Voltar para Menus
                </a>
                <h1 class="text-3xl font-serif font-bold text-secondary">Novo Item de Menu</h1>
            </div>

            <div class="card-glass p-8">
                <?php if(isset($error)): ?>
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 border border-red-100">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Label (Título)</label>
                            <input type="text" name="label" class="form-input" placeholder="Ex: Relatórios" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Rota (URL)</label>
                            <input type="text" name="route" class="form-input" placeholder="/relatorios" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ícone (Phosphor)</label>
                            <div class="flex gap-2">
                                <span class="inline-flex items-center px-3 rounded border border-r-0 border-gray-300 bg-gray-50 text-gray-500 text-sm">ph-</span>
                                <input type="text" name="icon" class="form-input rounded-l-none" placeholder="chart-line" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Módulo</label>
                            <select name="module_id" class="form-input">
                                <option value="">Global (Todos)</option>
                                <?php foreach($modules as $mod): ?>
                                    <option value="<?php echo $mod['id']; ?>"><?php echo $mod['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ordem</label>
                            <input type="number" name="order" class="form-input" value="0">
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-3">
                        <a href="/admin/menus/index.php" class="btn-outline no-underline">Cancelar</a>
                        <button type="submit" class="btn-primary">
                            Salvar Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
