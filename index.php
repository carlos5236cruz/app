<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
$csrf = generate_csrf_token();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = 'Token CSRF inválido';
    } else {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';
        if (is_locked_out($pdo, $email)) {
            $error = 'Muitas tentativas. Tente novamente em alguns minutos.';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            if ($user && password_verify($senha, $user['senha_hash'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nome' => $user['nome'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                record_login_attempt($pdo, $email, true);
                header('Location: /dashboard.php');
                exit;
            } else {
                record_login_attempt($pdo, $email, false);
                $error = 'Credenciais inválidas';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" class="bg-black">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INFO-CEL ASSISTEC | Login</title>
    <link rel="manifest" href="/assets/manifest.json">
    <meta name="theme-color" content="#000000">
    <link rel="apple-touch-icon" href="/assets/icons/icon-192.png">
    <script defer src="/assets/service-worker-loader.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#000000] text-white">
    <div class="w-full max-w-md bg-[#2D2D2D] rounded-2xl p-6 shadow-xl">
        <div class="flex items-center gap-3 mb-6">
            <img src="/assets/logo.svg" alt="Logo" class="w-12 h-12">
            <div>
                <p class="text-sm uppercase tracking-wide text-gray-300">TÉC PK</p>
                <h1 class="text-2xl font-bold text-white">INFO-CEL ASSISTEC</h1>
            </div>
        </div>
        <?php if ($error): ?>
            <div class="mb-4 bg-red-800 text-red-100 p-3 rounded-lg text-sm"><?=sanitize($error)?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?=$csrf?>">
            <label class="block text-sm text-gray-200">Email
                <input type="email" name="email" required class="mt-1 w-full rounded-lg bg-[#000000] border border-gray-700 text-white p-3" placeholder="email@exemplo.com">
            </label>
            <label class="block text-sm text-gray-200">Senha
                <input type="password" name="senha" required class="mt-1 w-full rounded-lg bg-[#000000] border border-gray-700 text-white p-3" placeholder="Sua senha">
            </label>
            <button class="w-full bg-white text-black font-semibold py-3 rounded-lg shadow hover:opacity-90 transition">Entrar</button>
        </form>
        <p class="text-center text-sm text-gray-400 mt-4">Primeiro acesso? <a href="/register.php" class="text-white underline">Criar conta</a></p>
    </div>
</body>
</html>
