<?php
/**
 * Inicio del login de Decap CMS con GitHub.
 * Decap abre esta URL en una ventana emergente; aquí se genera el `state`
 * anti-CSRF y se redirige a la pantalla de autorización de GitHub.
 * Compatible con PHP 7.4+.
 */

// TODO: ruta real en cPanel (carpeta de inicio, FUERA de public_html).
const DECAP_OAUTH_CONFIG = '/home/USUARIO/decap-oauth-config.php';
const DECAP_REDIRECT_URI = 'https://delcampocoopman.cl/oauth/callback.php';

header('Cache-Control: no-store');

if (!is_readable(DECAP_OAUTH_CONFIG)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Error de configuración del acceso al administrador. Contacte al soporte técnico.';
    exit;
}

$config = require DECAP_OAUTH_CONFIG;

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/oauth/',
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Lax', // GitHub vuelve con una navegación GET de primer nivel
]);
session_start();

$state = bin2hex(random_bytes(16));
$_SESSION['decap_oauth_state'] = $state;

$query = http_build_query([
    'client_id'    => $config['client_id'],
    'redirect_uri' => DECAP_REDIRECT_URI,
    'scope'        => $config['scope'],
    'state'        => $state,
]);

header('Location: https://github.com/login/oauth/authorize?' . $query, true, 302);
exit;
