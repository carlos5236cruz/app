<?php
function sanitize($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function convert_date_to_mysql(?string $date): ?string
{
    if (!$date) return null;
    [$d, $m, $y] = array_pad(explode('/', $date), 3, null);
    if (!$d || !$m || !$y) return null;
    return sprintf('%04d-%02d-%02d', $y, $m, $d);
}

function format_brl(float $value): string
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function json_response(array $payload): void
{
    header('Content-Type: application/json');
    echo json_encode($payload);
    exit;
}
?>
