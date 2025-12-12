<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
$id = $_GET['id'] ?? 0;
$stmt=$pdo->prepare('SELECT o.*, c.nome as cliente_nome FROM ordens_servico o LEFT JOIN clientes c ON c.id=o.cliente_id WHERE o.id=:id');
$stmt->execute([':id'=>$id]);
$os=$stmt->fetch();
if(!$os){die('OS não encontrada');}
require_once __DIR__ . '/../vendor/autoload.php';
use Dompdf\Dompdf;
$html = '<h1>Ordem de Serviço #'.sanitize($os['numero_os']).'</h1>';
$html .= '<p>Cliente: '.sanitize($os['cliente_nome']).'</p>';
$html .= '<p>Descrição: '.sanitize($os['descricao_servico']).'</p>';
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();
$dompdf->stream('os-'.$os['numero_os'].'.pdf');
