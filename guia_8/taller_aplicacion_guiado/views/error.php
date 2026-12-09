<!-- views/error.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error de Validacion - MVC</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
    </style>
</head>
<body>
    <h2 style="color: #b00020;">Error en la Solicitud</h2>
    <p><?= htmlspecialchars($mensajeError ?? 'Ha ocurrido un error inesperado.', ENT_QUOTES, 'UTF-8') ?></p>
    <a href="index.php">Regresar al formulario</a>
</body>
</html>
