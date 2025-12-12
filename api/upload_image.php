<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['success'=>false,'error'=>'Método inválido']);
if (!verify_csrf_token()) json_response(['success'=>false,'error'=>'CSRF inválido']);
$allowed = ['image/jpeg'=>'jpg','image/png'=>'png'];
if (!isset($_FILES['file'])) json_response(['success'=>false,'error'=>'Arquivo ausente']);
$file = $_FILES['file'];
if ($file['size'] > 5*1024*1024) json_response(['success'=>false,'error'=>'Arquivo grande']);
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
if (!isset($allowed[$mime])) json_response(['success'=>false,'error'=>'Tipo inválido']);
$ext = $allowed[$mime];
$destDir = __DIR__ . '/../uploads';
if (!is_dir($destDir)) mkdir($destDir, 0755, true);
$filename = uniqid('img_').'_'.time().'.'.$ext;
move_uploaded_file($file['tmp_name'], $destDir.'/'.$filename);
json_response(['success'=>true,'data'=>['path'=>'uploads/'.$filename]]);
