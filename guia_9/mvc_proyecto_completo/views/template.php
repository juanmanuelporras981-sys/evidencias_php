<!-- ARCHIVO: views/template.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicando el Patron MVC Guia Completa</title>
    <style>
        header, nav, section { padding: 15px; margin: 10px 0; border: 1px solid #cbd5e1; }
        nav a { margin-right: 15px; text-decoration: none; color: #003366; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <h1>Logotipo Institucional</h1>
    </header>

    <!-- Inclusion del modulo de navegacion -->
    <?php include "views/modules/navegacion.php"; ?>

    <!-- Seccion dinamica invocada desde el Controlador -->
    <section>
        <?php
            $mvc = new MVCController();
            $mvc->enlacesPaginasController();
        ?>
    </section>

</body>
</html>
