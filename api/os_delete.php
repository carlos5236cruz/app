<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') json_response(['success'=>false,'error'=>'Método inválido']);
$id = $_GET['id'] ?? 0;
$stmt=$pdo->prepare('DELETE FROM ordens_servico WHERE id=:id');
$stmt->execute([':id'=>$id]);
json_response(['success'=>true]);
