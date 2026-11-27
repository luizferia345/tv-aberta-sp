<?php
declare(strict_types=1);

define('TVA_APP_ACCESS', true);
define('TVA_ROOT', dirname(__DIR__));

date_default_timezone_set('America/Sao_Paulo');

$config = require TVA_ROOT . '/config/site.php';

if (!empty($config['site']['production'])) {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

require_once TVA_ROOT . '/app/security.php';
require_once TVA_ROOT . '/app/repository.php';

tva_start_secure_session();
tva_send_security_headers($config);

/**
 * Helper simples para renderizar uma página com header e footer padrão.
 */
function tva_site_config(): array
{
    global $config;
    return $config;
}
