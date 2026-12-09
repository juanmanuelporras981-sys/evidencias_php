<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Web MVC - ADSO</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>

<body>
    <header>
        <h1>Plataforma de Gestion MVC</h1>
    </header>

    <?php include __DIR__ . '/modules/nav.php'; ?>

    <main class="contenedor-principal">
        <?php
        $controller = new \App\Controllers\FormularioController();
        $controller->traerPaginaController();
        ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> Programa ADSO - SENA. Todos los derechos reservados.</p>
    </footer>
</body>

</html>
