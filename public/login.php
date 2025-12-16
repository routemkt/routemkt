<?php
require_once __DIR__ . '/../src/Core/Auth.php';

// Handle Login Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validation and DB check
    $loginResult = \Core\Auth::login($email, $password);

    if ($loginResult === true) {
        if (\Core\Auth::isSuperAdmin()) {
            header('Location: /admin/dashboard.php');
        } else {
            header('Location: /index.php');
        }
        exit;
    } elseif ($loginResult === 'tenant_inactive') {
        $error = "Acesso bloqueado: Sua empresa está inativa ou suspensa. Contate o suporte.";
    } else {
        $error = "E-mail ou senha incorretos.";
    }
}

// If already logged in, redirect
if (\Core\Auth::check()) {
    header('Location: /index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KIT360º</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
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

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/main.css">
</head>
<body class="bg-body min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Background Decoration -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
        <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-[10%] -right-[10%] w-[40%] h-[40%] bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-[10%] left-[20%] w-[40%] h-[40%] bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full max-w-md p-6">
        <div class="text-center mb-8">
            <!-- Placeholder Logo -->
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-xl bg-gradient-to-br from-primary to-purple-400 mb-4 shadow-lg text-white">
                 <i class="ph ph-hexagon text-3xl"></i>
            </div>
            <h1 class="text-3xl font-serif font-bold text-secondary mb-2">Bem-vindo ao KIT360º</h1>
            <p class="text-gray-500">Faça login para acessar seu ecossistema.</p>
        </div>

        <div class="card-glass p-8">
            <?php if(isset($error)): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 border border-red-100 flex items-center gap-2">
                    <i class="ph ph-warning-circle text-xl"></i>
                    <span class="text-sm font-medium"><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <form action="#" method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">E-mail Corporativo</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="ph ph-envelope text-gray-400 text-lg"></i>
                        </div>
                        <input type="email" name="email" id="email" class="form-input pl-10" placeholder="seu@email.com.br" required>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-sm font-medium text-gray-700">Senha</label>
                        <a href="#" class="text-sm font-medium text-primary hover:text-purple-700">Esqueceu a senha?</a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="ph ph-lock-key text-gray-400 text-lg"></i>
                        </div>
                        <input type="password" name="password" id="password" class="form-input pl-10" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full shadow-lg shadow-purple-500/30">
                    Entrar na Plataforma
                    <i class="ph ph-arrow-right ml-2 font-bold"></i>
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-500">
                    Não tem uma conta?
                    <a href="#" class="font-medium text-primary hover:text-purple-700">Fale com vendas</a>
                </p>
            </div>
        </div>

        <div class="mt-8 text-center text-xs text-gray-400">
            &copy; <?php echo date('Y'); ?> KIT360º Ecosystem. Todos os direitos reservados.
        </div>
    </div>

    <!-- Animation Styles for Blobs -->
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</body>
</html>
