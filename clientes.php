<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_login();
$clientes = $pdo->query('SELECT * FROM clientes ORDER BY created_at DESC LIMIT 50')->fetchAll();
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
<title>Clientes</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Clientes</h1>
    <button class="ml-auto bg-white text-black px-3 py-2 rounded" onclick="document.getElementById('modal').classList.remove('hidden')">+ Novo</button>
</header>
<main class="p-4 space-y-2">
    <?php foreach($clientes as $c): ?>
    <div class="bg-[#2D2D2D] p-3 rounded-xl flex items-center gap-3">
        <div>
            <p class="font-semibold"><?=sanitize($c['nome'])?></p>
            <p class="text-sm text-gray-300">WhatsApp: <a href="https://wa.me/55<?=sanitize($c['whatsapp'])?>" class="underline" target="_blank">Chat</a></p>
        </div>
        <a href="/os_create.php?cliente=<?=$c['id']?>" class="ml-auto bg-black border border-gray-700 px-3 py-2 rounded">Nova OS</a>
    </div>
    <?php endforeach; ?>
</main>
<div id="modal" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center p-4">
    <form method="POST" action="/api/clientes_api.php" class="bg-[#2D2D2D] p-4 rounded-xl space-y-3 w-full max-w-sm">
        <input type="hidden" name="csrf_token" value="<?=generate_csrf_token()?>">
        <h2 class="text-lg font-semibold">Adicionar cliente</h2>
        <input name="nome" placeholder="Nome" class="w-full bg-black border border-gray-700 rounded p-2">
        <input name="whatsapp" placeholder="WhatsApp" class="w-full bg-black border border-gray-700 rounded p-2">
        <div class="flex gap-2 justify-end">
            <button type="button" onclick="document.getElementById('modal').classList.add('hidden')" class="px-3 py-2 bg-black border border-gray-700 rounded">Cancelar</button>
            <button class="px-3 py-2 bg-white text-black rounded">Salvar</button>
        </div>
    </form>
</div>
<?=$nav?>
</body>
</html>
