<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
    if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
    $stmt=$pdo->prepare('INSERT INTO pecas (codigo,nome,custo,preco_venda,quantidade,fornecedor) VALUES (:c,:n,:custo,:preco,:q,:f)');
    $stmt->execute([':c'=>$_POST['codigo'],':n'=>$_POST['nome'],':custo'=>(float)$_POST['custo'],':preco'=>(float)$_POST['preco_venda'],':q'=>(int)$_POST['quantidade'],':f'=>$_POST['fornecedor']]);
    json_response(['success'=>true]);
}
$data=$pdo->query('SELECT * FROM pecas ORDER BY nome ASC')->fetchAll();
json_response(['success'=>true,'data'=>$data]);
