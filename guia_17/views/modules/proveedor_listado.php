<?php

declare(strict_types=1);

use App\Controllers\ProveedorController;
use App\Middleware\SessionGuard;
use function Views\e;

SessionGuard::proteger();

$proveedores = ProveedorController::listarProveedoresController();
?>
<section class="contenido-modulo">
    <h2>Listado General de Proveedores</h2>
    <p>Gestión CRUD de proveedores activos con desinfección XSS y borrado lógico.</p>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
        <div class="alerta alerta-exito">Proveedor eliminado (borrado lógico) correctamente.</div>
    <?php endif; ?>

    <?php if (empty($proveedores)): ?>
        <p class="tabla-vacia">No se encontraron proveedores registrados.</p>
        <a href="index.php?action=proveedor_registrar" class="btn btn-primary">Registrar Primer Proveedor</a>
    <?php else: ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIT</th>
                        <th>Razón Social</th>
                        <th>Teléfono</th>
                        <th>Correo Electrónico</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td><?= e((string) $proveedor['id']) ?></td>
                            <td><?= e((string) $proveedor['nit']) ?></td>
                            <td><?= e((string) $proveedor['razon_social']) ?></td>
                            <td><?= e((string) ($proveedor['telefono'] ?? '')) ?></td>
                            <td><?= e((string) ($proveedor['email'] ?? '')) ?></td>
                            <td>
                                <a href="index.php?action=proveedor_editar&id=<?= e((string) $proveedor['id']) ?>">Editar</a> |
                                <a href="index.php?action=proveedor_borrar&id=<?= e((string) $proveedor['id']) ?>"
                                   onclick="return confirm('¿Desea eliminar este proveedor?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
