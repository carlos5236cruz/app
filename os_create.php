<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_once __DIR__ . '/src/garantia_utils.php';
require_once __DIR__ . '/src/stock_utils.php';
require_login();
$csrf = generate_csrf_token();
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token()) {
        $error = 'Token CSRF inválido';
    } else {
        $numero = $_POST['numero_os'] ?? '';
        $cliente_id = $_POST['cliente_id'] ?? null;
        $marca_id = $_POST['marca_id'] ?? null;
        $tipo = $_POST['tipo_aparelho'] ?? '';
        $modelo = $_POST['modelo'] ?? '';
        $cor = $_POST['cor'] ?? '';
        $descricao = $_POST['descricao_servico'] ?? '';
        $data_inicio = convert_date_to_mysql($_POST['data_inicio_garantia'] ?? '') ?: null;
        $periodo = $_POST['garantia_periodo'] ?? 'Sem garantia';
        $valor_total = (float)($_POST['valor_total'] ?? 0);
        $gastos = (float)($_POST['gastos'] ?? 0);
        $tecnico = current_user()['id'];
        $expiracao = calcular_expiracao($periodo, $data_inicio);
        $status = definir_status($periodo, $data_inicio, $expiracao);
        $lucro = $valor_total - $gastos;
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO ordens_servico (numero_os, cliente_id, tipo_aparelho, marca_id, modelo, cor, descricao_servico, data_inicio_garantia, garantia_periodo, data_expiracao_garantia, status_garantia, valor_total, gastos, lucro, fotos, tecnico_id, created_at, updated_at) VALUES (:numero, :cliente, :tipo, :marca, :modelo, :cor, :descricao, :data_inicio, :periodo, :expiracao, :status, :valor, :gastos, :lucro, :fotos, :tecnico, NOW(), NOW())');
            $stmt->execute([
                ':numero' => $numero,
                ':cliente' => $cliente_id,
                ':tipo' => $tipo,
                ':marca' => $marca_id,
                ':modelo' => $modelo,
                ':cor' => $cor,
                ':descricao' => $descricao,
                ':data_inicio' => $data_inicio,
                ':periodo' => $periodo,
                ':expiracao' => $expiracao,
                ':status' => $status,
                ':valor' => $valor_total,
                ':gastos' => $gastos,
                ':lucro' => $lucro,
                ':fotos' => json_encode([]),
                ':tecnico' => $tecnico
            ]);
            $pdo->commit();
            $message = 'Ordem de serviço cadastrada';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Erro ao salvar OS: ' . $e->getMessage();
        }
    }
}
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
    <title>Criar OS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Nova Ordem de Serviço</h1>
</header>
<main class="p-4 space-y-4">
    <?php if ($message): ?><div class="bg-green-800 text-green-100 p-3 rounded"><?=sanitize($message)?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-800 text-red-100 p-3 rounded"><?=sanitize($error)?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="space-y-3 bg-[#2D2D2D] p-4 rounded-xl">
        <input type="hidden" name="csrf_token" value="<?=$csrf?>">
        <div class="grid grid-cols-2 gap-3">
            <label class="text-sm">Número OS
                <input name="numero_os" required class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
            <label class="text-sm">Cliente ID
                <input name="cliente_id" class="mt-1 w-full bg-black border border-gray-700 rounded p-2" placeholder="autocomplete via API">
            </label>
            <label class="text-sm">WhatsApp
                <input name="whatsapp" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
            <label class="text-sm">Tipo do aparelho
                <select name="tipo_aparelho" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
                    <option>Smartphone</option>
                    <option>Tablet</option>
                    <option>Notebook</option>
                </select>
            </label>
            <label class="text-sm">Marca
                <input name="marca_id" class="mt-1 w-full bg-black border border-gray-700 rounded p-2" placeholder="ID ou nova marca">
            </label>
            <label class="text-sm">Modelo
                <input name="modelo" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
            <label class="text-sm">Cor
                <input name="cor" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
            <label class="text-sm">Técnico responsável
                <input name="tecnico_display" disabled value="<?=sanitize(current_user()['nome'])?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
        </div>
        <label class="text-sm block">Serviço realizado
            <textarea name="descricao_servico" class="mt-1 w-full bg-black border border-gray-700 rounded p-2"></textarea>
        </label>
        <div class="grid grid-cols-2 gap-3">
            <label class="text-sm">Data início garantia (DD/MM/AAAA)
                <input name="data_inicio_garantia" class="mt-1 w-full bg-black border border-gray-700 rounded p-2" placeholder="10/01/2024">
            </label>
            <label class="text-sm">Tempo de garantia
                <select name="garantia_periodo" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
                    <option>Sem garantia</option>
                    <option>30 dias</option>
                    <option>3 meses</option>
                    <option>6 meses</option>
                    <option>1 ano</option>
                </select>
            </label>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <label class="text-sm">Valor total cobrado
                <input type="number" step="0.01" name="valor_total" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
            <label class="text-sm">Gastos detalhados (peças/frete)
                <input type="number" step="0.01" name="gastos" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
        </div>
        <label class="text-sm block">Upload de Fotos
            <input type="file" name="fotos[]" multiple accept="image/png,image/jpeg" class="mt-1 w-full text-sm text-gray-300">
            <p class="text-xs text-gray-400">Validação: PNG/JPEG até 5MB cada.</p>
        </label>
        <label class="text-sm block">Assinatura digital
            <canvas id="signature" class="bg-white rounded w-full h-32"></canvas>
            <input type="hidden" name="assinatura" id="assinatura">
        </label>
        <div class="flex justify-end gap-2">
            <a href="/os_list.php" class="px-4 py-2 bg-black border border-gray-700 rounded">Cancelar</a>
            <button class="px-4 py-2 bg-white text-black font-semibold rounded">Salvar OS</button>
        </div>
    </form>
</main>
<?=$nav?>
<script>
const canvas = document.getElementById('signature');
if (canvas) {
  const ctx = canvas.getContext('2d');
  let drawing = false;
  canvas.addEventListener('pointerdown', e => {drawing=true; ctx.moveTo(e.offsetX,e.offsetY);});
  canvas.addEventListener('pointermove', e => {if(!drawing) return; ctx.lineTo(e.offsetX,e.offsetY); ctx.stroke();});
  window.addEventListener('pointerup', ()=>{drawing=false; document.getElementById('assinatura').value = canvas.toDataURL('image/png');});
}
</script>
</body>
</html>
