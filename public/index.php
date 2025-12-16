<?php
require_once __DIR__ . '/../src/Core/Auth.php';

if (!\Core\Auth::check()) {
    header('Location: /login.php');
    exit;
}

$user = \Core\Auth::user();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KIT360º</title>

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

    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <main class="md:ml-64 p-8 transition-all duration-300">
        <!-- Header -->
        <header class="mb-8">
            <h1 class="text-3xl font-serif font-bold text-secondary mb-2">Olá, <?php echo explode(' ', $user->name)[0]; ?>!</h1>
            <p class="text-gray-500">Bem-vindo ao seu painel de controle do Ecossistema KIT360º.</p>
        </header>

        <!-- Main Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

            <!-- Col 1: Access Info -->
            <div class="card-glass p-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <i class="ph ph-user-circle text-9xl text-primary"></i>
                </div>
                <h2 class="text-xl font-bold text-secondary mb-4 flex items-center gap-2">
                    <i class="ph ph-identification-card text-primary"></i> Seu Acesso
                </h2>
                <div class="space-y-3 relative z-10">
                    <div>
                        <span class="text-sm text-gray-400 block">Usuário</span>
                        <span class="font-medium text-gray-800"><?php echo $user->name; ?></span>
                    </div>
                    <div>
                        <span class="text-sm text-gray-400 block">E-mail</span>
                        <span class="font-medium text-gray-800"><?php echo $user->email; ?></span>
                    </div>
                    <div>
                        <span class="text-sm text-gray-400 block">Status da Conta</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            Ativo
                        </span>
                    </div>
                    <div>
                        <span class="text-sm text-gray-400 block">Último Acesso</span>
                        <span class="font-medium text-gray-800"><?php echo date('d/m/Y H:i'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Col 2: Getting Started -->
            <div class="card-glass p-6">
                <h2 class="text-xl font-bold text-secondary mb-4 flex items-center gap-2">
                    <i class="ph ph-rocket-launch text-orange-500"></i> Por onde começar?
                </h2>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 text-green-600 flex items-center justify-center mt-0.5">
                            <i class="ph ph-check text-xs font-bold"></i>
                        </div>
                        <span class="text-gray-600 text-sm">Verifique os dados da sua empresa no menu Configurações.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mt-0.5">
                            <span class="text-xs font-bold">2</span>
                        </div>
                        <span class="text-gray-600 text-sm">Cadastre seus primeiros produtos no <strong>Kitproduto360</strong>.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="flex-shrink-0 w-6 h-6 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mt-0.5">
                            <span class="text-xs font-bold">3</span>
                        </div>
                        <span class="text-gray-600 text-sm">Crie uma nova campanha e defina as datas.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Quick Shortcuts -->
        <h3 class="text-lg font-serif font-bold text-secondary mb-4">Acesso Rápido</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

            <?php if (\Core\Auth::hasModule('kitcampanha')): ?>
            <a href="/campanhas" class="group card-glass p-4 hover:shadow-md transition-all border-l-4 border-l-[#10B981] flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center text-[#10B981] group-hover:scale-110 transition-transform">
                    <i class="ph ph-megaphone text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800">Campanhas</h4>
                    <p class="text-xs text-gray-500">Gerenciar ativos</p>
                </div>
            </a>
            <?php endif; ?>

            <?php if (\Core\Auth::hasModule('kitproduto')): ?>
            <a href="/produtos" class="group card-glass p-4 hover:shadow-md transition-all border-l-4 border-l-[#F97316] flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center text-[#F97316] group-hover:scale-110 transition-transform">
                    <i class="ph ph-package text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800">Produtos</h4>
                    <p class="text-xs text-gray-500">Catálogo base</p>
                </div>
            </a>
            <?php endif; ?>

            <?php if (\Core\Auth::hasModule('kitdesign')): ?>
            <a href="/design" class="group card-glass p-4 hover:shadow-md transition-all border-l-4 border-l-[#06B6D4] flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-cyan-50 flex items-center justify-center text-[#06B6D4] group-hover:scale-110 transition-transform">
                    <i class="ph ph-paint-brush text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800">Design</h4>
                    <p class="text-xs text-gray-500">Automação criativa</p>
                </div>
            </a>
            <?php endif; ?>

            <?php if (\Core\Auth::hasModule('kitmidia')): ?>
            <a href="/midia" class="group card-glass p-4 hover:shadow-md transition-all border-l-4 border-l-[#D946EF] flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-pink-50 flex items-center justify-center text-[#D946EF] group-hover:scale-110 transition-transform">
                    <i class="ph ph-image text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800">Mídia</h4>
                    <p class="text-xs text-gray-500">Gestão de ativos</p>
                </div>
            </a>
            <?php endif; ?>

            <!-- Global Admin Shortcut -->
            <a href="/admin/users" class="group card-glass p-4 hover:shadow-md transition-all border-l-4 border-gray-800 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center text-gray-800 group-hover:scale-110 transition-transform">
                    <i class="ph ph-users-three text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800">Usuários</h4>
                    <p class="text-xs text-gray-500">Administração</p>
                </div>
            </a>

        </div>

    </main>
</body>
</html>
