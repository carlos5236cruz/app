<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/garantia_utils.php';
require_once __DIR__ . '/../src/stock_utils.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'Método inválido']);
if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$data_inicio = convert_date_to_mysql($_POST['data_inicio_garantia'] ?? '') ?: null;
$periodo = $_POST['garantia_periodo'] ?? 'Sem garantia';
$exp = calcular_expiracao($periodo, $data_inicio);
$status = definir_status($periodo, $data_inicio, $exp);
$valor = (float)($_POST['valor_total'] ?? 0);
$gastos = (float)($_POST['gastos'] ?? 0);
$lucro = $valor - $gastos;
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO ordens_servico (numero_os, cliente_id, tipo_aparelho, marca_id, modelo, cor, descricao_servico, data_inicio_garantia, garantia_periodo, data_expiracao_garantia, status_garantia, valor_total, gastos, lucro, fotos, assinatura, tecnico_id, created_at, updated_at) VALUES (:numero,:cliente,:tipo,:marca,:modelo,:cor,:descricao,:data_inicio,:periodo,:exp,:status,:valor,:gastos,:lucro,:fotos,:assinatura,:tecnico,NOW(),NOW())');
    $stmt->execute([
        ':numero'=>$_POST['numero_os'],
        ':cliente'=>$_POST['cliente_id'],
        ':tipo'=>$_POST['tipo_aparelho'],
        ':marca'=>$_POST['marca_id'],
        ':modelo'=>$_POST['modelo'],
        ':cor'=>$_POST['cor'],
        ':descricao'=>$_POST['descricao_servico'],
        ':data_inicio'=>$data_inicio,
        ':periodo'=>$periodo,
        ':exp'=>$exp,
        ':status'=>$status,
        ':valor'=>$valor,
        ':gastos'=>$gastos,
        ':lucro'=>$lucro,
        ':fotos'=>json_encode($_POST['fotos'] ?? []),
        ':assinatura'=>$_POST['assinatura'] ?? null,
        ':tecnico'=>current_user()['id']
    ]);
    $pdo->commit();
    json_response(['success'=>true,'data'=>['id'=>$pdo->lastInsertId()]]);
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(['success'=>false,'error'=>$e->getMessage()]);
}
