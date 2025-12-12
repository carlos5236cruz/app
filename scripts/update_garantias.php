<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/garantia_utils.php';
$stmt = $pdo->query("SELECT id, garantia_periodo, data_inicio_garantia FROM ordens_servico");
$rows = $stmt->fetchAll();
foreach ($rows as $row) {
    $exp = calcular_expiracao($row['garantia_periodo'], $row['data_inicio_garantia']);
    $status = definir_status($row['garantia_periodo'], $row['data_inicio_garantia'], $exp);
    $up = $pdo->prepare('UPDATE ordens_servico SET data_expiracao_garantia=:e, status_garantia=:s WHERE id=:id');
    $up->execute([':e'=>$exp, ':s'=>$status, ':id'=>$row['id']]);
}
echo "Garantias recalculadas em " . date('Y-m-d H:i:s');
