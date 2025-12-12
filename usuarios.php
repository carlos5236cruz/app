<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_role('admin');
$usuarios = $pdo->query('SELECT id, nome, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
$nav = '<nav class="fixed bottom-0 inset-x-0 bg-[#000000] border-t border-gray-800 grid grid-cols-5 text-center text-xs text-gray-200">'
    .' <a href="/dashboard.php" class="p-3">Home</a>'
    .' <a href="/os_list.php" class="p-3">OS</a>'
    .' <a href="/clientes.php" class="p-3">Clientes</a>'
    .' <a href="/financeiro.php" class="p-3">Financeiro</a>'
    .' <a href="/usuarios.php" class="p-3">Perfil</a>'
    .'</nav>';
?>
<!DOCTYPE html>
<html lang="pt-BR" class="bg-black">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usuários</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Usuários</h1>
    <a href="/register.php" class="ml-auto bg-white text-black px-3 py-2 rounded">+ Novo usuário</a>
</header>
<main class="p-4 space-y-2">
    <?php foreach($usuarios as $u): ?>
    <div class="bg-[#2D2D2D] p-3 rounded-xl flex items-center">
        <div>
            <p class="font-semibold"><?=sanitize($u['nome'])?> (<?=sanitize($u['role'])?>)</p>
            <p class="text-xs text-gray-300"><?=sanitize($u['email'])?></p>
        </div>
        <span class="ml-auto text-xs text-gray-400">Desde <?=sanitize($u['created_at'])?></span>
    </div>
    <?php endforeach; ?>
</main>
<?=$nav?>
</body>
</html>
