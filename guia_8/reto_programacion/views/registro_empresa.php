<!-- views/registro_empresa.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Empresas Clientes - Girardot (MVC PHP 8.x)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 15px; background: #f4f6f9; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { color: #00324d; margin-top: 0; }
        .form-group { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #39a900; color: #fff; border: none; padding: 10px 18px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        button:hover { background: #2d8600; }
        .alert-success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #00324d; color: #fff; }
    </style>
    <script>
        function validarEmpresaCliente(event) {
            const nit = document.getElementById('nit').value.trim();
            const razonSocial = document.getElementById('razon_social').value.trim();
            const sector = document.getElementById('sector_economico').value.trim();
            const correo = document.getElementById('correo').value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            const direccion = document.getElementById('direccion').value.trim();

            const regexNit = /^[0-9]{6,12}(-[0-9])?$/;
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const regexTel = /^[0-9]{7,10}$/;

            if (!regexNit.test(nit)) {
                alert('Filtro Vista (Cliente): Ingrese un NIT valido (6 a 12 digitos, ej. 900123456-1).');
                event.preventDefault();
                return false;
            }
            if (razonSocial.length < 3) {
                alert('Filtro Vista (Cliente): La razon social debe tener al menos 3 caracteres.');
                event.preventDefault();
                return false;
            }
            if (sector === '') {
                alert('Filtro Vista (Cliente): Seleccione un sector economico.');
                event.preventDefault();
                return false;
            }
            if (!regexEmail.test(correo)) {
                alert('Filtro Vista (Cliente): Ingrese un correo electronico valido.');
                event.preventDefault();
                return false;
            }
            if (!regexTel.test(telefono)) {
                alert('Filtro Vista (Cliente): El telefono debe contener entre 7 y 10 digitos numericos.');
                event.preventDefault();
                return false;
            }
            if (direccion.length < 5) {
                alert('Filtro Vista (Cliente): Ingrese una direccion valida en Girardot.');
                event.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
    <div class="card">
        <h2>Registro de Empresas Clientes - Region Girardot</h2>

        <?php if (!empty($mensajeExito)): ?>
            <div class="alert-success"><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($mensajeError)): ?>
            <div class="alert-error"><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="index.php?action=guardar" method="POST" onsubmit="return validarEmpresaCliente(event)">
            <div class="form-group">
                <label for="nit">NIT de la Empresa:</label>
                <input type="text" id="nit" name="nit" placeholder="Ej: 900456789-1" required>
            </div>
            <div class="form-group">
                <label for="razon_social">Razon Social:</label>
                <input type="text" id="razon_social" name="razon_social" placeholder="Ej: Turismo y Comercio Girardot S.A.S." required>
            </div>
            <div class="form-group">
                <label for="sector_economico">Sector Economico:</label>
                <select id="sector_economico" name="sector_economico" required>
                    <option value="">-- Seleccione un sector --</option>
                    <option value="Turismo y Hoteleria">Turismo y Hoteleria</option>
                    <option value="Comercio y Servicios">Comercio y Servicios</option>
                    <option value="Agroindustria">Agroindustria</option>
                    <option value="Tecnologia y Software">Tecnologia y Software</option>
                    <option value="Construccion">Construccion</option>
                </select>
            </div>
            <div class="form-group">
                <label for="correo">Correo Electronico Corporativo:</label>
                <input type="email" id="correo" name="correo" placeholder="contacto@empresa.com" required>
            </div>
            <div class="form-group">
                <label for="telefono">Telefono de Contacto:</label>
                <input type="text" id="telefono" name="telefono" placeholder="Ej: 3101234567" required>
            </div>
            <div class="form-group">
                <label for="direccion">Direccion en Girardot:</label>
                <input type="text" id="direccion" name="direccion" placeholder="Ej: Calle 16 # 10-45 Centro, Girardot" required>
            </div>
            <button type="submit">Registrar Empresa</button>
        </form>
    </div>

    <div class="card">
        <h2>Empresas Clientes Registradas (Girardot)</h2>
        <?php if (!empty($empresas)): ?>
            <table>
                <thead>
                    <tr>
                        <th>NIT</th>
                        <th>Razon Social</th>
                        <th>Sector</th>
                        <th>Correo</th>
                        <th>Telefono</th>
                        <th>Direccion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($empresas as $emp): ?>
                        <tr>
                            <td><?= htmlspecialchars($emp['nit'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($emp['razon_social'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($emp['sector_economico'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($emp['correo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($emp['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($emp['direccion'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aun no hay empresas registradas en la base de datos.</p>
        <?php endif; ?>
    </div>
</body>
</html>
