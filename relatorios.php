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
<title>Relatórios</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Relatórios</h1>
</header>
<main class="p-4 space-y-3">
    <div class="bg-[#2D2D2D] p-4 rounded-xl text-sm space-y-2">
        <p>Use os filtros abaixo para gerar relatórios por marca, técnico e período.</p>
        <form class="grid grid-cols-2 gap-2">
            <input placeholder="Período inicial (YYYY-MM-DD)" class="bg-black border border-gray-700 rounded p-2">
            <input placeholder="Período final (YYYY-MM-DD)" class="bg-black border border-gray-700 rounded p-2">
            <input placeholder="Marca" class="bg-black border border-gray-700 rounded p-2">
            <input placeholder="Técnico" class="bg-black border border-gray-700 rounded p-2">
            <button class="col-span-2 bg-white text-black px-3 py-2 rounded">Gerar</button>
        </form>
        <p class="text-gray-300">Para exportação, use /api/os_export_pdf.php e /api/os_list.php?export=csv.</p>
    </div>
</main>
<?=$nav?>
</body>
</html>
