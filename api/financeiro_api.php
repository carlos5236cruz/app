<?php
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/utils.php';
require_once __DIR__ . '/../src/financeiro_utils.php';
require_login();
$inicio = $_GET['inicio'] ?? null;
$fim = $_GET['fim'] ?? null;
$resumo = resumo_financeiro($pdo, $inicio, $fim);
if(($_GET['export']??'')==='csv'){
    header('Content-Type: text/csv'); header('Content-Disposition: attachment; filename="financeiro.csv"');
    $out=fopen('php://output','w');
    fputcsv($out,['receitas','gastos','lucro','pagamentos']);
    fputcsv($out,$resumo);
    fclose($out); exit;
}
json_response(['success'=>true,'data'=>$resumo]);
