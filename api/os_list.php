<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_login();
$query = 'SELECT o.*, c.nome as cliente_nome, m.nome as marca_nome FROM ordens_servico o LEFT JOIN clientes c ON c.id=o.cliente_id LEFT JOIN marcas m ON m.id=o.marca_id ORDER BY o.created_at DESC';
$data = $pdo->query($query)->fetchAll();
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="os.csv"');
    $out=fopen('php://output','w');
    fputcsv($out,array_keys($data[0]??[]));
    foreach($data as $row){fputcsv($out,$row);} fclose($out); exit;
}
json_response(['success'=>true,'data'=>$data]);
