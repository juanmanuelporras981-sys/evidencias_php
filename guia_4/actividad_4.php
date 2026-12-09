<?php

declare(strict_types=1);


function procesarPedido(array $productos, float $descuento = 0.0): float
{
    $subtotal = 0.0;

    foreach ($productos as $producto) {
        $precio = (float) ($producto['precio'] ?? 0.0);
        $cantidad = (int) ($producto['cantidad'] ?? 1);
        $subtotal += $precio * $cantidad;
    }

    // Si el descuento se pasa como porcentaje entero (ej. 15), se convierte a 0.15;
    // si ya viene como decimal (ej. 0.15), se usa directamente.
    $porcentaje = $descuento > 1 ? ($descuento / 100) : $descuento;
    $porcentaje = max(0.0, min(1.0, $porcentaje));

    $totalPagar = $subtotal * (1 - $porcentaje);

    return round($totalPagar, 2);
}

$carrito = [
    ['nombre' => 'Teclado Mecanico', 'precio' => 120.00, 'cantidad' => 1],
    ['nombre' => 'Mouse Inalambrico', 'precio' => 45.50, 'cantidad' => 2],
    ['nombre' => 'Alfombrilla XL', 'precio' => 20.00, 'cantidad' => 1],
];

$descuentoAplicado = 10.0; // 10%
$totalFinal = procesarPedido($carrito, $descuentoAplicado);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de Compra</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        .factura { max-width: 480px; border: 1px solid #ccc; padding: 1.5rem; border-radius: 8px; }
        .total { font-size: 1.25rem; font-weight: bold; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="factura">
        <h2>Factura de Compra</h2>
        <ul>
            <?php foreach ($carrito as $item): ?>
                <?php $cant = $item['cantidad'] ?? 1; ?>
                <li>
                    <?= htmlspecialchars((string) $item['nombre']) ?>
                    (x<?= $cant ?>) - $<?= number_format((float) $item['precio'] * $cant, 2) ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p>Descuento aplicado: <?= htmlspecialchars((string) $descuentoAplicado) ?>%</p>
        <p class="total">Total a pagar: $<?= number_format(procesarPedido($carrito, $descuentoAplicado), 2) ?></p>
    </div>
</body>
</html>