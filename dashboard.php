<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_login();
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
    <title>Dashboard</title>
    <link rel="manifest" href="/assets/manifest.json">
    <script defer src="/assets/service-worker-loader.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-16">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <div>
        <p class="text-xs text-gray-300">Bem-vindo de volta</p>
        <h1 class="text-xl font-semibold">Painel TÉC PK</h1>
    </div>
    <div class="ml-auto flex gap-2">
        <a href="/os_create.php" class="bg-white text-black px-3 py-2 rounded-lg text-sm">+ OS</a>
        <a href="/estoque.php" class="bg-gray-100 text-black px-3 py-2 rounded-lg text-sm">+ Peça</a>
    </div>
</header>
<main class="p-4 space-y-4">
    <div class="grid grid-cols-2 gap-3">
        <div class="bg-[#2D2D2D] p-4 rounded-xl shadow">
            <p class="text-xs text-gray-400">OS abertas</p>
            <p class="text-2xl font-bold">--</p>
        </div>
        <div class="bg-[#2D2D2D] p-4 rounded-xl shadow">
            <p class="text-xs text-gray-400">Lucro estimado</p>
            <p class="text-2xl font-bold">--</p>
        </div>
    </div>
    <div class="bg-[#2D2D2D] p-4 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-2">Atalhos rápidos</h2>
        <div class="flex flex-wrap gap-2">
            <a href="/os_list.php" class="px-3 py-2 bg-black border border-gray-700 rounded-lg">Listar OS</a>
            <a href="/clientes.php" class="px-3 py-2 bg-black border border-gray-700 rounded-lg">Clientes</a>
            <a href="/marcas.php" class="px-3 py-2 bg-black border border-gray-700 rounded-lg">Marcas</a>
            <a href="/relatorios.php" class="px-3 py-2 bg-black border border-gray-700 rounded-lg">Relatórios</a>
        </div>
    </div>
</main>
<?=$nav?>
</body>
</html>
