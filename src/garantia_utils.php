<?php
function calcular_expiracao(string $periodo, ?string $data_inicio): ?string
{
    if (!$data_inicio || $periodo === 'Sem garantia') {
        return null;
    }
    $intervalMap = [
        '30 dias' => '30 DAY',
        '3 meses' => '3 MONTH',
        '6 meses' => '6 MONTH',
        '1 ano'   => '1 YEAR'
    ];
    $interval = $intervalMap[$periodo] ?? null;
    if (!$interval) return null;
    $stmt = "SELECT DATE_ADD(:data_inicio, INTERVAL $interval) as expiracao";
    // Using DateTime to avoid extra DB call if PDO not available
    $dt = DateTime::createFromFormat('Y-m-d', $data_inicio);
    if (!$dt) return null;
    [$amount, $unit] = explode(' ', $interval);
    $dt->modify("+{$amount} {$unit}");
    return $dt->format('Y-m-d');
}

function definir_status(?string $periodo, ?string $data_inicio, ?string $data_expiracao): string
{
    if (!$periodo || $periodo === 'Sem garantia' || !$data_inicio) {
        return 'sem';
    }
    if ($data_expiracao && $data_expiracao >= date('Y-m-d')) {
        return 'vigente';
    }
    return 'vencida';
}
?>
