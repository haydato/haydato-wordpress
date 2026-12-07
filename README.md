<img src="assets/haydato-icon.svg" width="64" height="64" alt="Logo de Haydato">

# Haydato RUC para WordPress

Consulta la razón social, el estado y la condición del RUC desde **Herramientas → Consulta RUC**. El plugin está dirigido a administradores de WordPress y realiza las consultas desde el servidor con la clave de Haydato.

1. Instala el ZIP de [Releases](https://github.com/haydato/haydato-wordpress/releases), o copia `haydato-ruc/` a `wp-content/plugins/`.
2. Define `HAYDATO_API_KEY` en el servidor. En `wp-config.php` puedes cargarla con `define('HAYDATO_API_KEY', getenv('HAYDATO_API_KEY') ?: '');`.
3. Activa **Haydato RUC** y consulta un RUC que estés autorizado a usar. La acción exige el permiso de administración de WordPress.

Para consultar desde pedidos, instala la [extensión de WooCommerce](https://github.com/haydato/haydato-woocommerce). La clave permanece en el servidor y las consultas consumen créditos de la cuenta.

Pruebas del cliente HTTP: `php tests/wordpress_client_test.php`.

## Guía para desarrolladores

### Requisitos

WordPress con permiso para instalar plugins, PHP 7.4 o superior y salida HTTPS hacia haydato.com.

### Flujo de consulta

El formulario exige manage_options y valida un nonce. La función haydato_ruc_lookup() usa wp_remote_get y envía x-api-key desde el servidor. El resultado se muestra en la pantalla de administración.

Todos los conectores consultan `GET https://haydato.com/api/ruc/{ruc}` desde el servidor. Mantén la clave fuera del repositorio y usa un RUC autorizado. Consulta los parámetros y la respuesta en la [referencia de RUC](https://haydato.com/documentacion#endpoint-ruc).

### Diagnóstico

Si el menú no aparece, revisa que el plugin esté activo y que tu usuario tenga manage_options. Si la consulta falla, comprueba que PHP lee la variable de entorno y que el servidor llega a haydato.com.

### Verificación

Ejecuta php tests/wordpress_client_test.php para probar el cliente de forma aislada. En una instalación de prueba, activa el plugin y comprueba el resultado en Herramientas.

[Guía en Haydato](https://haydato.com/documentacion#wordpress)
