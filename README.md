<img src="assets/haydato-icon.svg" width="64" height="64" alt="Logo de Haydato">

# Haydato RUC para WordPress

Consulta la razón social, el estado y la condición del RUC desde **Herramientas → Consulta RUC**. El plugin está dirigido a administradores de WordPress y realiza las consultas desde el servidor con la clave de Haydato.

1. Instala el ZIP de [Releases](https://github.com/haydato/haydato-wordpress/releases), o copia `haydato-ruc/` a `wp-content/plugins/`.
2. Define `HAYDATO_API_KEY` en el servidor. En `wp-config.php` puedes cargarla con `define('HAYDATO_API_KEY', getenv('HAYDATO_API_KEY') ?: '');`.
3. Activa **Haydato RUC** y consulta un RUC que estés autorizado a usar. La acción exige el permiso de administración de WordPress.

Para consultar desde pedidos, instala la [extensión de WooCommerce](https://github.com/haydato/haydato-woocommerce). La clave permanece en el servidor y las consultas consumen créditos de la cuenta.

Pruebas del cliente HTTP: `php tests/wordpress_client_test.php`.
