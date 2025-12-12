<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'Método inválido']);
if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$nome=$_POST['nome']??''; $email=$_POST['email']??''; $senha=$_POST['senha']??''; $role=$_POST['role']??'normal';
$hash = password_hash($senha, PASSWORD_DEFAULT);
$stmt=$pdo->prepare('INSERT INTO users (nome,email,senha_hash,role,created_at) VALUES (:n,:e,:h,:r,NOW())');
$stmt->execute([':n'=>$nome,':e'=>$email,':h'=>$hash,':r'=>$role]);
json_response(['success'=>true,'data'=>['id'=>$pdo->lastInsertId()]]);
