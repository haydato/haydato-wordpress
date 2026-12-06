<?php
define('ABSPATH', __DIR__);
define('HAYDATO_API_KEY', 'mock-key');
class WP_Error {
    public $code;
    public function __construct($code, $message) { $this->code = $code; }
}
function add_action($hook, $callback) {}
function is_wp_error($response) { return $response instanceof WP_Error; }
function wp_remote_retrieve_response_code($response) { return $response['status']; }
function wp_remote_retrieve_body($response) { return $response['body']; }
function expect_value($expected, $actual) {
    if ($expected !== $actual) throw new RuntimeException('Resultado de prueba inesperado.');
}
function wp_remote_get($url, $args) {
    expect_value('https://haydato.com/api/ruc/20000000000', $url);
    expect_value('mock-key', $args['headers']['x-api-key']);
    expect_value(0, $args['redirection']);
    return $GLOBALS['fixture'];
}

require __DIR__ . '/../haydato-ruc/haydato-ruc.php';
expect_value('haydato_ruc', haydato_ruc_lookup('123')->code);
$fixture = ['status' => 200, 'body' => '{"success":true,"data":{"ruc":"20000000000","estado":"ACTIVO"}}'];
expect_value('ACTIVO', haydato_ruc_lookup('20000000000')['estado']);
$fixture = ['status' => 200, 'body' => '{"success":true,"data":{"ruc":"99999999999"}}'];
expect_value('haydato_response', haydato_ruc_lookup('20000000000')->code);
$fixture = ['status' => 404, 'body' => '{"success":false}'];
expect_value('haydato_response', haydato_ruc_lookup('20000000000')->code);
echo "WordPress: 4 pruebas pasaron.\n";
