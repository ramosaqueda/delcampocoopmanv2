<?php
/**
 * Retorno del login de Decap CMS con GitHub.
 * Valida el `state`, intercambia el `code` por un token y se lo entrega a la
 * ventana de Decap con el handshake por postMessage que espera el backend github:
 *   1. popup  → opener: "authorizing:github"
 *   2. opener → popup:  (cualquier mensaje; se verifica su origen)
 *   3. popup  → opener: "authorization:github:success:{token,provider}" o ":error:{message}"
 * Nunca se usa '*' como targetOrigin. Compatible con PHP 7.4+.
 */

// TODO: ruta real en cPanel (carpeta de inicio, FUERA de public_html). Debe coincidir con auth.php.
const DECAP_OAUTH_CONFIG = '/home/USUARIO/decap-oauth-config.php';
const DECAP_REDIRECT_URI = 'https://delcampocoopman.cl/oauth/callback.php';

header('Cache-Control: no-store');
header('Content-Type: text/html; charset=utf-8');

if (!is_readable(DECAP_OAUTH_CONFIG)) {
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><p>Error de configuración del acceso al administrador. Contacte al soporte técnico.</p>';
    exit;
}

$config = require DECAP_OAUTH_CONFIG;
$allowedOrigin = $config['allowed_origin'];

/**
 * Responde la página que entrega el resultado a la ventana de Decap y termina.
 */
function decap_respond($status, array $payload, $allowedOrigin, $visibleText)
{
    $flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    $message = 'authorization:github:' . $status . ':' . json_encode($payload, JSON_UNESCAPED_UNICODE);
    $jsOrigin = json_encode($allowedOrigin, $flags);
    $jsMessage = json_encode($message, $flags);
    $text = htmlspecialchars($visibleText, ENT_QUOTES, 'UTF-8');

    echo <<<HTML
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="robots" content="noindex">
  <title>Acceso al administrador</title>
</head>
<body>
  <p id="estado">{$text}</p>
  <script>
    (function () {
      var allowedOrigin = {$jsOrigin};
      var message = {$jsMessage};
      if (!window.opener) {
        document.getElementById('estado').textContent =
          'Abra el administrador desde /admin para iniciar sesión.';
        return;
      }
      function receive(event) {
        if (event.origin !== allowedOrigin) return;
        window.removeEventListener('message', receive, false);
        window.opener.postMessage(message, event.origin);
      }
      window.addEventListener('message', receive, false);
      window.opener.postMessage('authorizing:github', allowedOrigin);
    })();
  </script>
</body>
</html>
HTML;
    exit;
}

function decap_error($message, $allowedOrigin)
{
    decap_respond('error', ['message' => $message], $allowedOrigin, $message);
}

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/oauth/',
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

$expectedState = isset($_SESSION['decap_oauth_state']) ? $_SESSION['decap_oauth_state'] : '';
unset($_SESSION['decap_oauth_state']); // un solo uso

if (isset($_GET['error'])) {
    decap_error('GitHub rechazó la autorización. Cierre esta ventana e intente nuevamente.', $allowedOrigin);
}

$state = isset($_GET['state']) && is_string($_GET['state']) ? $_GET['state'] : '';
$code = isset($_GET['code']) && is_string($_GET['code']) ? $_GET['code'] : '';

if ($expectedState === '' || $state === '' || !hash_equals($expectedState, $state)) {
    decap_error('No se pudo verificar la solicitud de acceso. Cierre esta ventana e intente nuevamente.', $allowedOrigin);
}
if ($code === '') {
    decap_error('GitHub no devolvió un código de autorización. Intente nuevamente.', $allowedOrigin);
}

$ch = curl_init('https://github.com/login/oauth/access_token');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query([
        'client_id'     => $config['client_id'],
        'client_secret' => $config['client_secret'],
        'code'          => $code,
        'redirect_uri'  => DECAP_REDIRECT_URI,
    ]),
    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT        => 15,
]);
$body = curl_exec($ch);
$httpStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlFailed = ($body === false);
curl_close($ch);

if ($curlFailed || $httpStatus !== 200) {
    decap_error('No fue posible comunicarse con GitHub. Intente nuevamente en unos minutos.', $allowedOrigin);
}

$data = json_decode($body, true);
if (!is_array($data) || empty($data['access_token']) || !is_string($data['access_token'])) {
    // GitHub responde 200 con {"error": ...} si el código expiró o ya se usó.
    decap_error('GitHub no entregó un token de acceso válido. Intente iniciar sesión nuevamente.', $allowedOrigin);
}

decap_respond(
    'success',
    ['token' => $data['access_token'], 'provider' => 'github'],
    $allowedOrigin,
    'Acceso concedido. Esta ventana se cerrará automáticamente.'
);
