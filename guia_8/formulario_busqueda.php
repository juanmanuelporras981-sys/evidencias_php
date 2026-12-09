<!-- Ejercicio 3: Vista con Primer Filtro del Lado del Cliente (JavaScript) -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Usuarios ADSO SENA</title>
    <script>
        // Primer Filtro: Validacion del lado del cliente (JavaScript)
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
    <h2>Modulo de Consulta Arquitectura MVC (Ejercicio 3)</h2>
    <form action="taller_aplicacion_guiado/public/index.php?action=buscar" method="POST" onsubmit="return validarFormularioCliente(event)">
        <label for="usuario_id">Codigo de Usuario (prueba 105 o 106):</label>
        <input type="number" id="usuario_id" name="usuario_id" required>
        <button type="submit">Consultar en Servidor</button>
    </form>
</body>
</html>
