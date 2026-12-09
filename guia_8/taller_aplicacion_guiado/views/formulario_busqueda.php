<!-- views/formulario_busqueda.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Usuarios ADSO SENA</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 30px auto; padding: 0 15px; }
        .aviso-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        input, button { padding: 8px 12px; font-size: 14px; }
        button { background: #00324d; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    </style>
    <script>
        function validarFormularioCliente(event) {
            const inputId = document.getElementById('usuario_id').value.trim();

            if (inputId === '' || isNaN(inputId) || parseInt(inputId) <= 0) {
                alert('Filtro Vista (Cliente): Ingrese un ID numerico valido antes de enviar la peticion.');
                event.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <h2>Modulo de Consulta Arquitectura MVC</h2>

    <?php if (!empty($mensajeError)): ?>
        <div class="aviso-error"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form action="index.php?action=buscar" method="POST" onsubmit="return validarFormularioCliente(event)">
        <label for="usuario_id">Codigo de Usuario (ej: 105, 106, 107):</label>
        <input type="number" id="usuario_id" name="usuario_id" required>
        <button type="submit">Consultar en Servidor</button>
    </form>
</body>
</html>
