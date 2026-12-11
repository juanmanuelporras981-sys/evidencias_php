<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$productoController = new ProductoController();
$productos = $productoController->listarProductosConProveedoresController();
?>
<section class="contenido-modulo">
    <h2>Listado General de Productos</h2>
    <p>Inventario relacional con categoría (1:N), proveedores asociados (N:M) y gestión CRUD.</p>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'creado'): ?>
        <div class="alerta alerta-exito">Producto registrado correctamente.</div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
        <div class="alerta alerta-exito">Producto actualizado correctamente.</div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
        <div class="alerta alerta-exito">Producto eliminado correctamente.</div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'error'): ?>
        <div class="alerta alerta-error">No se pudo completar la operación sobre el producto.</div>
    <?php endif; ?>

    <?php if (empty($productos)): ?>
        <p class="tabla-vacia">No existen productos registrados.</p>
    <?php else: ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Proveedores</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= e((string) $producto['id']) ?></td>
                            <td><?= e((string) $producto['codigo']) ?></td>
                            <td><?= e((string) $producto['nombre']) ?></td>
                            <td><strong><?= e((string) $producto['categoria_nombre']) ?></strong></td>
                            <td>$<?= number_format((float) $producto['precio'], 2) ?></td>
                            <td><?= e((string) $producto['stock']) ?></td>
                            <td><?= e((string) ($producto['proveedores_nombres'] ?? 'Sin proveedores')) ?></td>
                            <td>
                                <a href="index.php?action=producto_editar&id=<?= e((string) $producto['id']) ?>">Editar</a> |
                                <a href="index.php?action=producto_borrar&id=<?= e((string) $producto['id']) ?>"
                                   onclick="return confirm('¿Desea eliminar este producto?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
