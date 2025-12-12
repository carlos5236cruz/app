<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_login();
$marcas = $pdo->query('SELECT * FROM marcas ORDER BY nome ASC')->fetchAll();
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
<title>Marcas</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Marcas</h1>
</header>
<main class="p-4 space-y-2">
    <form method="POST" action="/api/marcas_api.php" class="flex gap-2 bg-[#2D2D2D] p-3 rounded-xl">
        <input type="hidden" name="csrf_token" value="<?=generate_csrf_token()?>">
        <input name="nome" placeholder="Nova marca" class="flex-1 bg-black border border-gray-700 rounded p-2">
        <button class="bg-white text-black px-3 py-2 rounded">Salvar</button>
    </form>
    <div class="grid grid-cols-2 gap-2">
        <?php foreach($marcas as $m): ?>
        <div class="bg-[#2D2D2D] p-3 rounded-xl flex justify-between items-center">
            <p class="font-semibold"><?=sanitize($m['nome'])?></p>
            <span class="text-xs text-gray-400">ID <?=sanitize($m['id'])?></span>
        </div>
        <?php endforeach; ?>
    </div>
</main>
<?=$nav?>
</body>
</html>
