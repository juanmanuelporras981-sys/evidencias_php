<?php

declare(strict_types=1);

use App\Middleware\SessionGuard;
use App\Controllers\UsuarioController;
use function Views\e;

// Vista privada: requiere sesión activa
SessionGuard::proteger();

$usuarios = UsuarioController::listarUsuarios();
?>
<section class="contenido-modulo">
    <h2>Listado General de Usuarios Registrados</h2>
    <p>Gestión CRUD con lectura multirregistro, desinfección XSS y borrado lógico (Soft Delete).</p>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
        <div class="alerta alerta-exito">Usuario actualizado correctamente.</div>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
        <div class="alerta alerta-exito">Usuario desactivado (borrado lógico) correctamente.</div>
    <?php endif; ?>

    <?php if (empty($usuarios)): ?>
        <p class="tabla-vacia">No se encontraron registros de usuarios activos en la base de datos.</p>
    <?php else: ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre Usuario</th>
                        <th>Correo Electrónico</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= e((string) $usuario['id']) ?></td>
                            <td><?= e((string) $usuario['usuario']) ?></td>
                            <td><?= e((string) $usuario['email']) ?></td>
                            <td><?= e((string) ($usuario['fecha_registro'] ?? '')) ?></td>
                            <td>
                                <a href="index.php?action=editar&id=<?= e((string) $usuario['id']) ?>">Editar</a> |
                                <a href="index.php?action=borrar&id=<?= e((string) $usuario['id']) ?>" onclick="return confirm('¿Está seguro de eliminar este usuario?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
