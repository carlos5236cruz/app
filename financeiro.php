<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_once __DIR__ . '/src/financeiro_utils.php';
require_login();
$resumo = resumo_financeiro($pdo);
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
<title>Financeiro</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Financeiro</h1>
    <a href="/api/financeiro_api.php?export=csv" class="ml-auto bg-white text-black px-3 py-2 rounded">Exportar CSV</a>
</header>
<main class="p-4 space-y-3">
    <div class="grid grid-cols-3 gap-3">
        <div class="bg-[#2D2D2D] p-4 rounded-xl">
            <p class="text-xs text-gray-400">Receitas</p>
            <p class="text-2xl font-bold"><?=format_brl($resumo['receitas'])?></p>
        </div>
        <div class="bg-[#2D2D2D] p-4 rounded-xl">
            <p class="text-xs text-gray-400">Gastos</p>
            <p class="text-2xl font-bold"><?=format_brl($resumo['gastos'])?></p>
        </div>
        <div class="bg-[#2D2D2D] p-4 rounded-xl">
            <p class="text-xs text-gray-400">Lucro</p>
            <p class="text-2xl font-bold"><?=format_brl($resumo['lucro'])?></p>
        </div>
    </div>
    <div class="bg-[#2D2D2D] p-4 rounded-xl text-sm">
        <p class="mb-2">Pagamentos registrados: <?=format_brl($resumo['pagamentos'])?></p>
        <p class="text-gray-300">Use os filtros na API /api/financeiro_api.php?inicio=YYYY-MM-DD&fim=YYYY-MM-DD para análises detalhadas.</p>
    </div>
</main>
<?=$nav?>
</body>
</html>
