# Guía 17 – Gestión de Relaciones Muchos a Muchos (N:M) en Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Construido directamente sobre la estructura completa de la **Guía 16**, conservando todo su diseño (`public/css/estilos.css`, `public/js/app.js`), plantilla (`views/template.php`, `header.php`, `footer.php`), autenticación, sesiones (`SessionGuard`), usuarios, categorías, logs y pruebas.

## Elementos agregados en la Guía 17

- **Base de datos (`database.sql`):** tabla `proveedores` y tabla pivote `producto_proveedor` con llave primaria compuesta (`producto_id`, `proveedor_id`) y claves foráneas con `ON DELETE CASCADE`.
- **Modelos (`models/ProveedorModel.php`, `models/ProductoModel.php`):** CRUD completo de proveedores con borrado lógico (`estado = 0`), registro y actualización transaccional de productos y proveedores (`beginTransaction()`, `commit()`, `rollBack()`) y listado con `GROUP_CONCAT`.
- **Controladores (`controllers/ProveedorController.php`, `controllers/ProductoController.php`, `controllers/RouterController.php`):** gestión de `proveedores[]`, edición de relaciones N:M y despacho de rutas `proveedor_borrar` y `producto_borrar`.
- **Vistas (`views/modules/proveedor_*.php`, `views/modules/producto_*.php`, `views/modules/nav.php`):** formularios con *checkboxes* dinámicos, tablas con listado de proveedores asociados y navegación activa (`PaginasController::claseActiva()`).
