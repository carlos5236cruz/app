<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
    $stmt=$pdo->prepare('INSERT INTO clientes (nome, whatsapp, created_at) VALUES (:n,:w,NOW())');
    $stmt->execute([':n'=>$_POST['nome'],':w'=>$_POST['whatsapp']]);
    json_response(['success'=>true,'data'=>['id'=>$pdo->lastInsertId()]]);
}
$data=$pdo->query('SELECT * FROM clientes ORDER BY nome ASC')->fetchAll();
json_response(['success'=>true,'data'=>$data]);
