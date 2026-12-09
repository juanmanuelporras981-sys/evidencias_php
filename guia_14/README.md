# Guía 14 – Borrado Lógico (Soft Delete) y Actualización Dinámica en MVC con PHP 8.x

Programa ADSO (228118) – SENA. Continúa el proyecto de las guías 10, 11, 12 y 13 completando el ciclo CRUD.

## Cambios implementados (Puntos 1 al 18 de la Guía 14)

1. **Base de datos (`database.sql`):** Se añade la columna `activo TINYINT(1) NOT NULL DEFAULT 1` a la tabla `usuarios` para soportar Borrado Lógico (*Soft Delete*).
2. **Modelo (`models/UsuarioModel.php`):**
   - `obtenerTodosUsuarios()` y `obtenerPorEmail()` filtran por `WHERE activo = 1`.
   - `obtenerUsuarioPorId(int $id): array|false`: consulta un usuario activo por ID para precargar el formulario de edición.
   - `actualizarUsuario(int $id, array $datos): bool`: ejecuta `UPDATE usuarios SET usuario = :usuario, email = :email WHERE id = :id AND activo = 1`.
   - `eliminarUsuario(int $id): bool`: ejecuta `UPDATE usuarios SET activo = 0 WHERE id = :id` (*Soft Delete*).
3. **Controladores (`controllers/UsuarioController.php` y `controllers/FormularioController.php`):**
   - `UsuarioController` incorpora `obtenerUsuarioPorId()`, `actualizarUsuario()` y `eliminarUsuario()`.
   - `FormularioController` intercepta `action=borrar`, valida el ID entero, ejecuta `UsuarioController::eliminarUsuario($id)` y redirige con PRG (`index.php?action=usuarios&status=deleted`).
4. **Enrutamiento (`models/Enlaces.php`):** Se registran `'editar' => 'views/modules/editar.php'` y `'borrar' => 'views/modules/usuarios.php'` en la lista blanca.
5. **Vistas (`views/modules/editar.php` y `views/modules/usuarios.php`):**
   - `editar.php` implementa la actualización en 2 fases (precarga vía `GET` con `<input type="hidden" name="id">` y persistencia vía `POST`), protegida por `SessionGuard::proteger()`.
   - `usuarios.php` añade confirmación `onclick="return confirm('¿Está seguro de eliminar este usuario?');"` en el enlace **Eliminar** y muestra alertas de actualización/eliminación.
6. **UML (`docs/uml/diagrama_componentes_crud.puml`):** Diagrama de Componentes UML de la arquitectura MVC CRUD completa.

## Verificación rápida

1. Si ya tenías la tabla `usuarios` de la Guía 13, ejecuta en MySQL Workbench:
   ```sql
   USE cursophp_adso;
   ALTER TABLE usuarios ADD COLUMN activo TINYINT(1) NOT NULL DEFAULT 1;
   ```
2. Copia la carpeta `guia_14` en `htdocs`, inicia sesión con `demo@sena.edu.co` / `PasswordDemo2026!` y prueba **Editar** y **Eliminar** en `http://localhost/guia_14/index.php?action=usuarios`.
