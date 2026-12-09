# Guía 13 – Lectura Multirregistro (READ), Iteración Dinámica en Vistas y Desinfección de Datos en MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10, 11 y 12.

## Cambios implementados (Puntos 1 al 9 de la Guía 13)

1. **`controllers/UsuarioController.php`**: Creado para separar responsabilidades (evitando el antipatrón *Controlador Dios* en `FormularioController.php`), incluyendo `registrarUsuario()` y `listarUsuarios()`.
2. **`views/modules/registro.php`**: Actualizado para invocar `\App\Controllers\UsuarioController::registrarUsuario()`.
3. **`index.php`**: Importa `views/helpers.php` y `controllers/UsuarioController.php`.
4. **`views/helpers.php`**: Implementa `Views\e(?string $value): string` con `htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` para prevenir ataques XSS.
5. **`models/UsuarioModel.php`**: Agrega `obtenerTodosUsuarios(): array` usando `prepare()`, `execute()` y `fetchAll(PDO::FETCH_ASSOC)`.
6. **`views/modules/usuarios.php`**: Renderiza la tabla dinámica con sintaxis alternativa (`if (...): ... else: ... endif;` y `foreach ($usuarios as $usuario): ... endforeach;`) desinfectando todas las salidas con `e(...)`.
7. **`docs/uml/diagrama_actividades_usuarios.puml`**: Diagrama de actividades UML del flujo de consulta multirregistro.

## Verificación de errores y prueba XSS (Punto 9)

1. Asegúrese de ejecutar `database.sql` en MySQL (puerto `3308`, base de datos `cursophp_adso`).
2. Inicie sesión con `demo@sena.edu.co` / `PasswordDemo2026!` y entre a **Usuarios** (`index.php?action=usuarios`).
3. Para probar la protección XSS, registre un usuario con nombre `<b onmouseover="alert('Prueba XSS')">Usuario Prueba</b>` (o `<b>Usuario Prueba</b>`) y verifique en el inspector del navegador que se renderiza como texto escapado (`&lt;b ...&gt;`).
