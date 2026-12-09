<?php

declare(strict_types=1);

function imprimirBienvenida(string $nombreCompleto): void
{
    echo strtoupper($nombreCompleto) . '<br>';
}

function calcularEdad(int $anioNacimiento): int
{
    $anioActual = (int) date('Y');
    return $anioActual - $anioNacimiento;
}

// Ejemplo de uso
imprimirBienvenida('juan manuel porras');
$edad = calcularEdad(1998);
echo "Edad: {$edad} años<br>";