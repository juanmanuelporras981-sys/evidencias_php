<?php
$perfilController = new \App\Controllers\PerfilController();
$datos = $perfilController->obtenerDatosPerfil();
?>
<section class="card-modulo">
    <h2>Perfil de Usuario</h2>
    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($datos['nombre']); ?></p>
    <p><strong>Correo:</strong> <?php echo htmlspecialchars($datos['correo']); ?></p>
    <p><strong>Rol:</strong> <?php echo htmlspecialchars($datos['rol']); ?></p>
    <p><strong>Estado Base de Datos:</strong> <?php echo htmlspecialchars($datos['estadoDb']); ?></p>
</section>
