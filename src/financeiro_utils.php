<?php
function resumo_financeiro(PDO $pdo, ?string $inicio = null, ?string $fim = null): array
{
    $where = [];
    $params = [];
    if ($inicio) { $where[] = 'created_at >= :inicio'; $params[':inicio'] = $inicio; }
    if ($fim) { $where[] = 'created_at <= :fim'; $params[':fim'] = $fim; }
    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $receita = $pdo->prepare("SELECT SUM(valor_total) FROM ordens_servico $whereSql");
    $receita->execute($params);
    $gastos = $pdo->prepare("SELECT SUM(gastos) FROM ordens_servico $whereSql");
    $gastos->execute($params);
    $pagamentos = $pdo->prepare("SELECT SUM(valor) FROM pagamentos");
    $pagamentos->execute();

    $totalReceitas = (float)$receita->fetchColumn();
    $totalGastos = (float)$gastos->fetchColumn();
    $totalPagamentos = (float)$pagamentos->fetchColumn();

    return [
        'receitas' => $totalReceitas,
        'gastos' => $totalGastos,
        'lucro' => $totalReceitas - $totalGastos,
        'pagamentos' => $totalPagamentos,
    ];
}
?>
