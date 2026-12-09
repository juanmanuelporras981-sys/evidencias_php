<?php

declare(strict_types=1);

function calcularTarifaServicioWeb(string $diaSemana, int $peticiones): float
{
    $tarifaBase = 0.10;
    $dia = strtolower(trim($diaSemana));

    $factorDia = match ($dia) {
        'lunes', 'martes', 'miercoles', 'miercoles', 'jueves', 'viernes' => 1.0,
        'sabado', 'sabado' => 0.80,
        'domingo' => 0.50,
        default => throw new InvalidArgumentException("Dia invalido: {$diaSemana}"),
    };

    $total = $peticiones * ($tarifaBase * $factorDia);

    for ($i = 0; $peticiones > 1000 && $i < 1; $i++) {
        $total *= 0.95;
    }

    return round($total, 4);
}


function simularFacturacionLote(array $loteClientes): array
{
    $facturas = [];
    $cantidadClientes = count($loteClientes);

    for ($i = 0; $i < $cantidadClientes; $i++) {
        $cliente = $loteClientes[$i];
        $monto = calcularTarifaServicioWeb((string) $cliente['dia'], (int) $cliente['peticiones']);

        $facturas[] = [
            'cliente' => (string) $cliente['cliente'],
            'dia' => (string) $cliente['dia'],
            'peticiones' => (int) $cliente['peticiones'],
            'total' => $monto,
        ];
    }

    return $facturas;
}

$loteDiezClientes = [
    ['cliente' => 'Cliente 1', 'dia' => 'lunes', 'peticiones' => 450],
    ['cliente' => 'Cliente 2', 'dia' => 'martes', 'peticiones' => 1200],
    ['cliente' => 'Cliente 3', 'dia' => 'miercoles', 'peticiones' => 800],
    ['cliente' => 'Cliente 4', 'dia' => 'jueves', 'peticiones' => 2500],
    ['cliente' => 'Cliente 5', 'dia' => 'viernes', 'peticiones' => 990],
    ['cliente' => 'Cliente 6', 'dia' => 'sabado', 'peticiones' => 600],
    ['cliente' => 'Cliente 7', 'dia' => 'sabado', 'peticiones' => 1500],
    ['cliente' => 'Cliente 8', 'dia' => 'domingo', 'peticiones' => 700],
    ['cliente' => 'Cliente 9', 'dia' => 'domingo', 'peticiones' => 1800],
    ['cliente' => 'Cliente 10', 'dia' => 'viernes', 'peticiones' => 3200],
];

$resultadoLote = simularFacturacionLote($loteDiezClientes);
$totalGeneral = 0.0;

for ($i = 0; $i < count($resultadoLote); $i++) {
    $fila = $resultadoLote[$i];
    $totalGeneral += $fila['total'];
    echo sprintf(
        "%s | Dia: %s | Peticiones: %d | Total: $%.4f%s",
        $fila['cliente'],
        $fila['dia'],
        $fila['peticiones'],
        $fila['total'],
        PHP_EOL
    );
}

echo sprintf("Total general: $%.4f%s", $totalGeneral, PHP_EOL);