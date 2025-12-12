<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'Método inválido']);
if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';
if (is_locked_out($pdo, $email)) {
    json_response(['success'=>false,'error'=>'Bloqueado temporariamente']);
}
$stmt = $pdo->prepare('SELECT id, nome, email, role, senha_hash FROM users WHERE email = :email');
$stmt->execute([':email'=>$email]);
$user = $stmt->fetch();
if ($user && password_verify($senha, $user['senha_hash'])) {
    $publicUser = ['id'=>$user['id'],'nome'=>$user['nome'],'email'=>$user['email'],'role'=>$user['role']];
    $_SESSION['user'] = $publicUser;
    record_login_attempt($pdo,$email,true);
    json_response(['success'=>true,'data'=>['user'=>$publicUser]]);
}
record_login_attempt($pdo,$email,false);
json_response(['success'=>false,'error'=>'Credenciais inválidas']);
