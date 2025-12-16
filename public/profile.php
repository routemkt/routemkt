<?php
require_once __DIR__ . '/../src/Core/Auth.php';
require_once __DIR__ . '/../src/Core/Database.php';

use Core\Auth;

if (!Auth::check()) {
    header('Location: /login.php');
    exit;
}

$user = Auth::user();
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only allow changing password or avatar
    $db = \Core\Database::getInstance()->getConnection();

    if ($db) {
        $password = $_POST['password'] ?? '';
        $avatar = $_POST['avatar'] ?? '';

        $sql = "UPDATE users SET avatar = :avatar";
        $params = ['avatar' => $avatar, 'id' => $user->id];

        if (!empty($password)) {
            $sql .= ", password = :password";
            $params['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $sql .= " WHERE id = :id";

        try {
            $stmt = $db->prepare($sql);
            if ($stmt->execute($params)) {
                $success = "Perfil atualizado com sucesso.";
                // Refresh session avatar
                $_SESSION['user_avatar'] = $avatar;
            } else {
                $error = "Erro ao atualizar perfil.";
            }
        } catch (\Exception $e) {
            $error = "Erro no banco de dados.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - KIT360º</title>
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

    <main class="md:ml-64 p-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-serif font-bold text-secondary mb-8">Meu Perfil</h1>

            <div class="card-glass p-8">
                <?php if($error): ?>
                    <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 border border-red-100">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="bg-green-50 text-green-600 p-4 rounded-lg mb-6 border border-green-100">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-6">
                    <div class="flex items-center gap-6 mb-6">
                        <div class="w-20 h-20 rounded-full bg-gray-200 overflow-hidden border-2 border-primary">
                            <?php if($user->avatar): ?>
                                <img src="<?php echo $user->avatar; ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="ph ph-user text-3xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900"><?php echo $user->name; ?></h2>
                            <p class="text-gray-500"><?php echo $user->email; ?></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Avatar URL</label>
                        <input type="text" name="avatar" class="form-input" value="<?php echo $user->avatar; ?>" placeholder="https://...">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nova Senha (Opcional)</label>
                        <input type="password" name="password" class="form-input" placeholder="••••••••">
                    </div>

                    <div class="pt-4 text-right">
                        <button type="submit" class="btn-primary">
                            Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
