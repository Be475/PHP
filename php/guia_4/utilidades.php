<?php

declare(strict_types=1);

/**
 * Calcula el valor del IVA de un monto.
 */
function calcularIVA(float $monto, float $tasa = 0.19): float
{
    return $monto * $tasa;
}

/**
 * Devuelve la cantidad formateada con el símbolo $.
 */
function formatearMoneda(float $cantidad): string
{
    return '$' . number_format($cantidad, 2, ',', '.');
}

// Ejemplo de uso
$monto = 100000.0;
$iva   = calcularIVA($monto);

echo 'Monto: ' . formatearMoneda($monto) . PHP_EOL;
echo 'IVA:   ' . formatearMoneda($iva) . PHP_EOL;
echo 'Total: ' . formatearMoneda($monto + $iva) . PHP_EOL;
?>