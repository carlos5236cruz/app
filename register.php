<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_role('admin');
$csrf = generate_csrf_token();
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = 'Token CSRF inválido';
    } else {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $role = $_POST['role'] ?? 'normal';
        if ($nome && $email && $senha) {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (nome, email, senha_hash, role, created_at) VALUES (:nome, :email, :hash, :role, NOW())');
            try {
                $stmt->execute([':nome' => $nome, ':email' => $email, ':hash' => $hash, ':role' => $role]);
                $message = 'Usuário criado com sucesso';
            } catch (PDOException $e) {
                $error = 'Erro ao criar usuário: ' . $e->getMessage();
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
    <title>Registrar usuário</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen p-4">
    <div class="max-w-xl mx-auto bg-[#2D2D2D] p-6 rounded-2xl shadow">
        <h1 class="text-2xl font-bold mb-4">Novo usuário</h1>
        <?php if ($message): ?><div class="bg-green-800 text-green-100 p-3 rounded mb-4"><?=sanitize($message)?></div><?php endif; ?>
        <?php if ($error): ?><div class="bg-red-800 text-red-100 p-3 rounded mb-4"><?=sanitize($error)?></div><?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?=$csrf?>">
            <label class="block text-sm">Nome
                <input type="text" name="nome" required class="w-full mt-1 bg-black border border-gray-700 rounded-lg p-3">
            </label>
            <label class="block text-sm">Email
                <input type="email" name="email" required class="w-full mt-1 bg-black border border-gray-700 rounded-lg p-3">
            </label>
            <label class="block text-sm">Senha
                <input type="password" name="senha" required class="w-full mt-1 bg-black border border-gray-700 rounded-lg p-3">
            </label>
            <label class="block text-sm">Perfil
                <select name="role" class="w-full mt-1 bg-black border border-gray-700 rounded-lg p-3">
                    <option value="admin">Admin</option>
                    <option value="tecnico">Técnico</option>
                    <option value="normal">Normal</option>
                </select>
            </label>
            <button class="w-full bg-white text-black font-semibold py-3 rounded-lg shadow">Salvar</button>
        </form>
    </div>
</body>
</html>
