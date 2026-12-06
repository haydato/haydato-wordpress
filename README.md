# Haydato RUC para WordPress

Consulta razón social, estado y condición desde **Herramientas → Consulta RUC**.

1. Instala el ZIP de [Releases](https://github.com/haydato/haydato-wordpress/releases), o copia `haydato-ruc/` a `wp-content/plugins/`.
2. Define `HAYDATO_API_KEY` en el servidor. En `wp-config.php` puedes cargarla con `define('HAYDATO_API_KEY', getenv('HAYDATO_API_KEY') ?: '');`.
3. Activa **Haydato RUC** y consulta un RUC que estés autorizado a usar. La acción exige el permiso de administración de WordPress.

Para consultar desde pedidos, instala la [extensión de WooCommerce](https://github.com/haydato/haydato-woocommerce). La clave permanece en el servidor y las consultas consumen créditos de la cuenta.

Pruebas del cliente HTTP: `php tests/wordpress_client_test.php`.
