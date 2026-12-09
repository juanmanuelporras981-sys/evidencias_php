<?php

declare(strict_types=1);

function calcularIVA(float $monto, float $tasa = 0.19): float
{
    return $monto * $tasa;
}

function formatearMoneda(float $cantidad): string
{
    return '$' . number_format($cantidad, 2, '.', ',');
}

// Ejemplo de prueba (opcional):
$subtotal = 150000.0;
$iva = calcularIVA($subtotal);
echo "Subtotal: " . formatearMoneda($subtotal) . PHP_EOL;
echo "IVA (19%): " . formatearMoneda($iva) . PHP_EOL;
echo "Total: " . formatearMoneda($subtotal + $iva) . PHP_EOL;