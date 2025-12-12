<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/garantia_utils.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'Método inválido']);
if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$id = $_POST['id'] ?? 0;
$data_inicio = convert_date_to_mysql($_POST['data_inicio_garantia'] ?? '') ?: null;
$periodo = $_POST['garantia_periodo'] ?? 'Sem garantia';
$exp = calcular_expiracao($periodo, $data_inicio);
$status = definir_status($periodo, $data_inicio, $exp);
$stmt=$pdo->prepare('UPDATE ordens_servico SET numero_os=:n, modelo=:modelo, cor=:cor, descricao_servico=:d, garantia_periodo=:p, data_inicio_garantia=:di, data_expiracao_garantia=:de, status_garantia=:s, valor_total=:v, gastos=:g, updated_at=NOW() WHERE id=:id');
$stmt->execute([':n'=>$_POST['numero_os'],':modelo'=>$_POST['modelo'],':cor'=>$_POST['cor'],':d'=>$_POST['descricao_servico'],':p'=>$periodo,':di'=>$data_inicio,':de'=>$exp,':s'=>$status,':v'=>(float)$_POST['valor_total'],':g'=>(float)$_POST['gastos'],':id'=>$id]);
json_response(['success'=>true]);
