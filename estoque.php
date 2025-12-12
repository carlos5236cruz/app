<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_login();
$pecas = $pdo->query('SELECT * FROM pecas ORDER BY nome ASC')->fetchAll();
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
<title>Estoque</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Estoque</h1>
</header>
<main class="p-4 space-y-3">
    <form method="POST" action="/api/estoque_api.php" class="bg-[#2D2D2D] p-4 rounded-xl space-y-2">
        <input type="hidden" name="csrf_token" value="<?=generate_csrf_token()?>">
        <div class="grid grid-cols-2 gap-2">
            <input name="nome" placeholder="Nome da peça" class="bg-black border border-gray-700 rounded p-2">
            <input name="codigo" placeholder="Código" class="bg-black border border-gray-700 rounded p-2">
            <input name="custo" type="number" step="0.01" placeholder="Custo" class="bg-black border border-gray-700 rounded p-2">
            <input name="preco_venda" type="number" step="0.01" placeholder="Preço venda" class="bg-black border border-gray-700 rounded p-2">
            <input name="quantidade" type="number" placeholder="Qtd" class="bg-black border border-gray-700 rounded p-2">
            <input name="fornecedor" placeholder="Fornecedor" class="bg-black border border-gray-700 rounded p-2">
        </div>
        <button class="bg-white text-black px-3 py-2 rounded">Salvar peça</button>
    </form>
    <div class="space-y-2">
        <?php foreach($pecas as $p): ?>
        <div class="bg-[#2D2D2D] p-3 rounded-xl flex items-center">
            <div>
                <p class="font-semibold"><?=sanitize($p['nome'])?></p>
                <p class="text-xs text-gray-400">Estoque: <?=sanitize($p['quantidade'])?> | Código: <?=sanitize($p['codigo'])?></p>
            </div>
            <?php if($p['quantidade'] < 3): ?><span class="ml-2 text-xs text-red-400">Estoque baixo</span><?php endif; ?>
            <span class="ml-auto text-sm"><?=format_brl((float)$p['preco_venda'])?></span>
        </div>
        <?php endforeach; ?>
    </div>
</main>
<?=$nav?>
</body>
</html>
