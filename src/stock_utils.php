<?php
function abater_estoque(PDO $pdo, array $pecas): bool
{
    try {
        $pdo->beginTransaction();
        foreach ($pecas as $item) {
            $stmt = $pdo->prepare('UPDATE pecas SET quantidade = quantidade - :q WHERE id = :id AND quantidade >= :q');
            $stmt->execute([':q' => $item['quantidade'], ':id' => $item['id']]);
            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }
            $log = $pdo->prepare('INSERT INTO estoque_movimentos (peca_id, quantidade, tipo, created_at) VALUES (:id, :q, "saida", NOW())');
            $log->execute([':id' => $item['id'], ':q' => $item['quantidade']]);
        }
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}
?>
