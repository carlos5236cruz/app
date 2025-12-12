<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/garantia_utils.php';
require_login();
if($_SERVER['REQUEST_METHOD']!=='POST') json_response(['success'=>false,'error'=>'Método inválido']);
if(!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$temp_id = $data['temp_id'] ?? null;
$numero = $data['numero_os'] ?? '';
$stmtCheck = $pdo->prepare('SELECT id FROM ordens_servico WHERE numero_os=:n');
$stmtCheck->execute([':n'=>$numero]);
if($stmtCheck->fetch()) json_response(['success'=>false,'error'=>'Número OS duplicado','conflict'=>true]);
$data_inicio = convert_date_to_mysql($data['data_inicio_garantia'] ?? '') ?: null;
$periodo = $data['garantia_periodo'] ?? 'Sem garantia';
$exp = calcular_expiracao($periodo,$data_inicio);
$status = definir_status($periodo,$data_inicio,$exp);
$stmt=$pdo->prepare('INSERT INTO ordens_servico (numero_os, cliente_id, tipo_aparelho, marca_id, modelo, cor, descricao_servico, data_inicio_garantia, garantia_periodo, data_expiracao_garantia, status_garantia, valor_total, gastos, lucro, fotos, assinatura, tecnico_id, created_at, updated_at) VALUES (:numero,:cliente,:tipo,:marca,:modelo,:cor,:descricao,:data_inicio,:periodo,:exp,:status,:valor,:gastos,:lucro,:fotos,:assinatura,:tecnico,NOW(),NOW())');
$stmt->execute([
    ':numero'=>$numero,
    ':cliente'=>$data['cliente_id'] ?? null,
    ':tipo'=>$data['tipo_aparelho'] ?? null,
    ':marca'=>$data['marca_id'] ?? null,
    ':modelo'=>$data['modelo'] ?? null,
    ':cor'=>$data['cor'] ?? null,
    ':descricao'=>$data['descricao_servico'] ?? null,
    ':data_inicio'=>$data_inicio,
    ':periodo'=>$periodo,
    ':exp'=>$exp,
    ':status'=>$status,
    ':valor'=>$data['valor_total'] ?? 0,
    ':gastos'=>$data['gastos'] ?? 0,
    ':lucro'=>($data['valor_total'] ?? 0) - ($data['gastos'] ?? 0),
    ':fotos'=>json_encode($data['fotos'] ?? []),
    ':assinatura'=>$data['assinatura'] ?? null,
    ':tecnico'=>current_user()['id']
]);
json_response(['success'=>true,'data'=>['temp_id'=>$temp_id,'real_id'=>$pdo->lastInsertId()]]);
