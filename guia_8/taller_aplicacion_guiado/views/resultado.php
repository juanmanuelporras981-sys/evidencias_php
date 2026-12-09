<!-- views/resultado.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de Consulta - MVC</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
    </style>
</head>
<body>
    <h2>Resultado de la Consulta</h2>
    <?php if (isset($usuario) && $usuario !== null): ?>
        <ul>
            <li><strong>ID:</strong> <?= htmlspecialchars((string)$usuario['id_usuario'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Email:</strong> <?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Rol:</strong> <?= htmlspecialchars($usuario['rol'], ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
    <?php else: ?>
        <p>No se encontro ningun usuario con el codigo especificado.</p>
    <?php endif; ?>
    <a href="index.php">Volver a consultar</a>
</body>
</html>
