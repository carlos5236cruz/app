<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_login();
$stmt = $pdo->query('SELECT o.*, c.nome as cliente_nome, m.nome as marca_nome FROM ordens_servico o LEFT JOIN clientes c ON c.id=o.cliente_id LEFT JOIN marcas m ON m.id=o.marca_id ORDER BY o.created_at DESC LIMIT 50');
$lista = $stmt->fetchAll();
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
    <title>Ordens de Serviço</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Ordens de Serviço</h1>
    <a href="/os_create.php" class="ml-auto bg-white text-black px-3 py-2 rounded">+ Nova</a>
</header>
<main class="p-4 space-y-3">
    <div class="bg-[#2D2D2D] p-3 rounded-xl">
        <form class="grid grid-cols-2 gap-2 text-sm">
            <input placeholder="Buscar por número, cliente ou modelo" class="col-span-2 bg-black border border-gray-700 rounded p-2">
            <select class="bg-black border border-gray-700 rounded p-2"><option>Status garantia</option></select>
            <select class="bg-black border border-gray-700 rounded p-2"><option>Marca</option></select>
        </form>
    </div>
    <div class="space-y-2">
        <?php foreach ($lista as $os): $color = $os['status_garantia']==='vigente'?'bg-green-500':($os['status_garantia']==='vencida'?'bg-red-500':'bg-black'); ?>
        <a href="/os_view.php?id=<?=$os['id']?>" class="block bg-[#2D2D2D] p-3 rounded-xl shadow hover:border-gray-500 border border-transparent">
            <div class="flex items-center gap-2">
                <span class="inline-block w-3 h-3 rounded-full <?=$color?>" title="<?=$os['status_garantia']?>"></span>
                <div>
                    <p class="text-sm text-gray-300">OS #<?=sanitize($os['numero_os'])?> · <?=sanitize($os['marca_nome'] ?? '')?> <?=sanitize($os['modelo'] ?? '')?></p>
                    <p class="text-white font-semibold"><?=sanitize($os['cliente_nome'] ?? 'Cliente')?></p>
                </div>
                <div class="ml-auto text-right text-sm text-gray-300">
                    <p><?=format_brl((float)$os['valor_total'])?></p>
                    <p class="text-xs">Atualizada <?=sanitize($os['updated_at'])?></p>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</main>
<?=$nav?>
</body>
</html>
