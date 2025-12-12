<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'Método inválido']);
if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$id = $_POST['id'] ?? 0;
$stmt=$pdo->prepare('DELETE FROM ordens_servico WHERE id=:id');
$stmt->execute([':id'=>$id]);
json_response(['success'=>true]);
