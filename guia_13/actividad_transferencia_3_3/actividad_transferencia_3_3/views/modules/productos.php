<?php

declare(strict_types=1);

use App\Controllers\ProductoController;
use function Views\e;

// Procesa registro si se envió el formulario de prueba
ProductoController::registrarProductoController();

// Obtiene la colección desde el Controlador
$productos = ProductoController::listarProductos();
?>

<section class="contenido-modulo">
    <h2>Listado General de Productos (Actividad de Transferencia 3.3)</h2>
    <p>Consulta multirregistro con <code>fetchAll(PDO::FETCH_ASSOC)</code>, sintaxis alternativa <code>foreach</code> y desinfección XSS mediante <code>Views\e()</code>.</p>

    <details class="panel-registro">
        <summary><strong>+ Registrar nuevo producto (Prueba de inserción y XSS)</strong></summary>
        <form method="post" action="index.php?action=productos" class="form-producto">
            <div>
                <label for="codigo">Código</label>
                <input type="text" id="codigo" name="codigo" maxlength="30" placeholder="PROD-005" required>
            </div>
            <div>
                <label for="nombre">Nombre del Producto</label>
                <input type="text" id="nombre" name="nombre" maxlength="100" placeholder="Ej. <b>Producto Prueba</b>" required>
            </div>
            <div>
                <label for="categoria">Categoría</label>
                <input type="text" id="categoria" name="categoria" maxlength="60" placeholder="Periféricos" required>
            </div>
            <div>
                <label for="precio">Precio (COP)</label>
                <input type="number" id="precio" name="precio" step="0.01" min="0" value="50000" required>
            </div>
            <div>
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" min="0" value="10" required>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Producto</button>
        </form>
    </details>

    <?php if (empty($productos)): ?>
        <p class="tabla-vacia">No hay productos registrados en la base de datos.</p>
    <?php else: ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= e((string) $producto['id']) ?></td>
                            <td><?= e((string) $producto['codigo']) ?></td>
                            <td><?= e((string) $producto['nombre']) ?></td>
                            <td><?= e((string) $producto['categoria']) ?></td>
                            <td>$<?= e(number_format((float) $producto['precio'], 2, ',', '.')) ?></td>
                            <td><?= e((string) $producto['stock']) ?></td>
                            <td><?= e((string) ($producto['fecha_registro'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
