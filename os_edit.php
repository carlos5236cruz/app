<?php
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/utils.php';
require_once __DIR__ . '/src/garantia_utils.php';
require_login();
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare('SELECT * FROM ordens_servico WHERE id=:id');
$stmt->execute([':id'=>$id]);
$os = $stmt->fetch();
$csrf = generate_csrf_token();
$message='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!verify_csrf_token()){$error='Token inválido';}
    else{
        $periodo=$_POST['garantia_periodo']??'Sem garantia';
        $data_inicio=convert_date_to_mysql($_POST['data_inicio_garantia']??'');
        $expiracao=calcular_expiracao($periodo,$data_inicio);
        $status=definir_status($periodo,$data_inicio,$expiracao);
        $stmtUp=$pdo->prepare('UPDATE ordens_servico SET numero_os=:n, modelo=:modelo, cor=:cor, descricao_servico=:desc, garantia_periodo=:p, data_inicio_garantia=:d, data_expiracao_garantia=:e, status_garantia=:s, valor_total=:v, gastos=:g, updated_at=NOW() WHERE id=:id');
        $stmtUp->execute([':n'=>$_POST['numero_os'],':modelo'=>$_POST['modelo'],':cor'=>$_POST['cor'],':desc'=>$_POST['descricao_servico'],':p'=>$periodo,':d'=>$data_inicio,':e'=>$expiracao,':s'=>$status,':v'=>(float)$_POST['valor_total'],':g'=>(float)$_POST['gastos'],':id'=>$id]);
        $message='OS atualizada';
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
    <title>Editar OS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#000000] text-white min-h-screen pb-20">
<header class="p-4 bg-[#2D2D2D] flex items-center gap-2 shadow">
    <h1 class="text-xl font-semibold">Editar OS #<?=sanitize($os['numero_os']??'')?> </h1>
</header>
<main class="p-4 space-y-4">
    <?php if ($message): ?><div class="bg-green-800 text-green-100 p-3 rounded"><?=sanitize($message)?></div><?php endif; ?>
    <?php if ($error): ?><div class="bg-red-800 text-red-100 p-3 rounded"><?=sanitize($error)?></div><?php endif; ?>
    <form method="POST" class="space-y-3 bg-[#2D2D2D] p-4 rounded-xl">
        <input type="hidden" name="csrf_token" value="<?=$csrf?>">
        <label class="text-sm block">Número OS
            <input name="numero_os" value="<?=sanitize($os['numero_os']??'')?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
        </label>
        <label class="text-sm block">Modelo
            <input name="modelo" value="<?=sanitize($os['modelo']??'')?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
        </label>
        <label class="text-sm block">Cor
            <input name="cor" value="<?=sanitize($os['cor']??'')?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
        </label>
        <label class="text-sm block">Serviço
            <textarea name="descricao_servico" class="mt-1 w-full bg-black border border-gray-700 rounded p-2"><?=sanitize($os['descricao_servico']??'')?></textarea>
        </label>
        <label class="text-sm block">Data início garantia
            <input name="data_inicio_garantia" value="<?= $os['data_inicio_garantia'] ? date('d/m/Y', strtotime($os['data_inicio_garantia'])) : '' ?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
        </label>
        <label class="text-sm block">Tempo de garantia
            <select name="garantia_periodo" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
                <?php foreach(['Sem garantia','30 dias','3 meses','6 meses','1 ano'] as $opt): ?>
                    <option <?=$os['garantia_periodo']===$opt?'selected':''?>><?=$opt?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="grid grid-cols-2 gap-3">
            <label class="text-sm">Valor total
                <input type="number" step="0.01" name="valor_total" value="<?=sanitize($os['valor_total']??0)?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
            <label class="text-sm">Gastos
                <input type="number" step="0.01" name="gastos" value="<?=sanitize($os['gastos']??0)?>" class="mt-1 w-full bg-black border border-gray-700 rounded p-2">
            </label>
        </div>
        <button class="px-4 py-2 bg-white text-black rounded">Salvar alterações</button>
    </form>
</main>
<?=$nav?>
</body>
</html>
