<?php

declare(strict_types=1);

function calcularInteresCompuesto(float $capital, float $tasa, int $periodos): float
{
    return $capital * ((1 + $tasa) ** $periodos);
}

// Ejemplo de uso externo:
$montoFinal = calcularInteresCompuesto(1000.0, 0.05, 3);
echo "Monto final: $" . number_format($montoFinal, 2);