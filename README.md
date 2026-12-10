# CANDE Velas Artesanales · Tienda en línea

Proyecto final de la asignatura **Negocios Web** (III Período 2026). Tienda en línea para **CANDE Velas Artesanales** ([@candevelasart](https://www.instagram.com/candevelasart/)), emprendimiento de velas de soja hechas a mano en La Esperanza, Intibucá.

- **Sitio publicado:** https://cande.free.nf
- **Video de presentación:** _(enlace de YouTube)_
- **Categoría del negocio:** Productos inventariables

## Funcionalidades

| Criterio | Qué incluye |
| --- | --- |
| Uso de MVC | Framework de la clase (SimplePHPMvcOop): controladores en `src/Controllers`, modelo (DAO) en `src/Dao`, vistas `.view.tpl` en `src/Views/templates`. |
| Esquema de seguridad | Registro e inicio de sesión, contraseñas con `password_hash`, roles ADMIN y CLIENTE con permisos por función, token anti-CSRF, salida escapada y `.htaccess` que protege la configuración. |
| Catálogo y carrito | Búsqueda, filtro por categoría, orden y paginación; existencias en tiempo real; carrito anónimo y autenticado con reserva de inventario y fusión al iniciar sesión. |
| Pasarela de pagos | PayPal sandbox (API REST v2): crea la orden, captura el pago, guarda la transacción y descuenta inventario en una transacción de base de datos. |
| Histórico de transacciones | Mis Compras y detalle por transacción, visibles solo para su dueño. |

El administrador gestiona productos (con foto guardada en la base de datos) desde el menú **Productos**.

## Tecnologías

PHP 8 · MySQL / MariaDB · PDO · HTML y CSS · PayPal REST API (sandbox) · XAMPP para desarrollo · InfinityFree para el despliegue.

## Estructura

```
index.php                 Punto de entrada: elige y ejecuta el controlador
nav.config.json           Menús públicos y privados
renameTo_parameters.env   Plantilla de configuración
docs/scripts/             Scripts de la base de datos
public/                   CSS, logo e imágenes del inicio
src/Controllers/          Catalogo, Cart, Sec, Checkout, Transacciones, Mnt
src/Dao/                  Acceso a datos por módulo
src/Utilities/            Seguridad, navegación, carrito, PayPal y utilidades
src/Views/templates/      Plantillas de cada pantalla
```

## Instalación local (XAMPP)

1. Clonar el repositorio dentro de `C:\xampp\htdocs\`.
2. Ejecutar `composer dump-autoload` para generar la carpeta `vendor`.
3. En phpMyAdmin, crear la base `cande` e importar en orden:
   - `docs/scripts/cande_instalacion.sql` (tablas, roles, categorías y productos)
   - `docs/scripts/07_products_img.sql` (fotos de los productos)
4. Copiar `renameTo_parameters.env` como `parameters.env` y completar la conexión a MySQL, `BASE_DIR` (por ejemplo `/pfcande_nw`) y las credenciales de PayPal sandbox.
5. Abrir `http://localhost/<carpeta>/`, crear la cuenta `admin@candevelas.com` e importar `docs/scripts/08_admin.sql` para darle el rol de administrador.

`parameters.env` no se sube al repositorio porque contiene contraseñas.

## Equipo

| Integrante | GitHub | Módulo |
| --- | --- | --- |
| Franci Abrego | [xFranciA](https://github.com/xFranciA) | Plantilla base, carretilla, mantenimiento de productos |
| [Nombre] | [dburgos8](https://github.com/dburgos8) | Catálogo |
| Carlos Nuñez | [carjnunezs36](https://github.com/carjnunezs36) | Seguridad |
| [Nombre] | [moonxstarnwn](https://github.com/moonxstarnwn) | Scripts de base de datos |
| [Nombre] | [yoselinmeraz43](https://github.com/yoselinmeraz43) | Histórico de compras |
| Oscar Lorenzo | [davidlgfx](https://github.com/davidlgfx) | Pasarela de pagos PayPal |

Los números de cuenta están en `integrantes.txt`.
