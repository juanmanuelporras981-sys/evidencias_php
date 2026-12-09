# Guía 16 – Gestión de Relaciones Uno a Muchos (1:N) en Arquitectura MVC con PHP 8.x

Programa ADSO (228118) – SENA. Implementa el módulo relacional `categorias` (1) y `productos` (N) desde el punto 3.3.3 hasta el cierre de la sección 3.3.4 (sin incluir la actividad de transferencia).

## Elementos agregados

- **Modelos (`models/CategoriaModel.php`, `models/ProductoModel.php`):** registro y consulta de categorías activas, registro de productos con llave foránea `categoria_id` y consulta con `INNER JOIN`.
- **Controladores (`controllers/CategoriaController.php`, `controllers/ProductoController.php`):** coordinación de categorías y productos, precarga de categorías para `<select>` dinámico y listado con categoría.
- **Vistas (`views/modules/categoria_registrar.php`, `views/modules/producto_registrar.php`, `views/modules/productos_listado.php`, `views/modules/nav.php`):** formularios de categorías y productos con `<select>` dinámico, tabla con `INNER JOIN` y enlaces en navegación.
- **Enrutamiento y entrada (`models/Enlaces.php`, `index.php`):** registro de vistas en lista blanca e inclusión de modelos y controladores.
- **UML (`docs/uml/diagrama_clases_relacional_1n.puml`):** diagrama de clases y asociación 1:N.
