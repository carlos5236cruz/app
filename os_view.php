<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_login();
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare('SELECT o.*, c.nome as cliente_nome, c.whatsapp FROM ordens_servico o LEFT JOIN clientes c ON c.id=o.cliente_id WHERE o.id=:id');
$stmt->execute([':id'=>$id]);
$os = $stmt->fetch();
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
    <title>Detalhes da OS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <a href="/os_list.php" class="text-sm text-gray-300">Voltar</a>
    <h1 class="text-xl font-semibold ml-2">OS #<?=sanitize($os['numero_os'] ?? '')?></h1>
    <a href="/api/os_export_pdf.php?id=<?=$id?>" class="ml-auto bg-white text-black px-3 py-2 rounded">Exportar PDF</a>
</header>
<main class="p-4 space-y-3">
    <?php if(!$os): ?><p>OS não encontrada.</p><?php else: ?>
    <div class="bg-[#2D2D2D] p-4 rounded-xl">
        <p class="text-sm text-gray-300">Cliente</p>
        <p class="text-lg font-semibold"><?=sanitize($os['cliente_nome'] ?? '')?></p>
        <p class="text-sm mt-1">WhatsApp: <a class="underline" href="https://wa.me/55<?=sanitize($os['whatsapp'] ?? '')?>" target="_blank">Abrir chat</a></p>
    </div>
    <div class="bg-[#2D2D2D] p-4 rounded-xl space-y-1 text-sm">
        <p>Modelo: <?=sanitize($os['modelo'] ?? '')?> (<?=sanitize($os['cor'] ?? '')?>)</p>
        <p>Garantia: <?=sanitize($os['garantia_periodo'] ?? 'Sem')?> · Expira em <?=sanitize($os['data_expiracao_garantia'] ?? 'N/A')?> (<?=sanitize($os['status_garantia'] ?? '')?>)</p>
        <p>Valor total: <?=format_brl((float)($os['valor_total'] ?? 0))?> | Gastos: <?=format_brl((float)($os['gastos'] ?? 0))?> | Lucro: <?=format_brl((float)($os['lucro'] ?? 0))?></p>
        <p>Observações: <?=sanitize($os['descricao_servico'] ?? '')?></p>
    </div>
    <div class="bg-[#2D2D2D] p-4 rounded-xl text-sm">
        <h2 class="font-semibold mb-2">Fotos</h2>
        <p class="text-gray-300">As imagens são exibidas aqui após upload via API.</p>
    </div>
    <div class="flex gap-2">
        <a href="/os_edit.php?id=<?=$id?>" class="flex-1 text-center bg-gray-100 text-black py-3 rounded">Editar</a>
        <a href="/api/os_delete.php?id=<?=$id?>" class="flex-1 text-center bg-red-600 text-white py-3 rounded" onclick="return confirm('Remover OS?');">Excluir</a>
    </div>
    <?php endif; ?>
</main>
<?=$nav?>
</body>
</html>
