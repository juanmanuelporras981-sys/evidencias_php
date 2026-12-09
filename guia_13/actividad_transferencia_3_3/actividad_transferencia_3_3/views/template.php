<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos - Guía 13 (3.3)</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>
    <?php include 'views/partials/header.php'; ?>
    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\FormularioController();
        $controller->traerPaginaController();
        ?>
    </main>
    <?php include 'views/partials/footer.php'; ?>
</body>
</html>
