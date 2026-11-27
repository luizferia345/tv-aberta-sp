<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

/**
 * Escapa texto para exibição segura em HTML (prevenção contra XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Verifica se a requisição atual utiliza HTTPS (considerando proxies confiáveis apenas quando padrão).
 */
function tva_is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if ((int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        return true;
    }
    if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return false;
}

/**
 * Inicia sessão PHP com parâmetros rígidos de segurança.
 */
function tva_start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => tva_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_name('TVASPSESSID');
    session_start();

    // Rotaciona ID periodicamente para mitigar fixação de sessão
    if (!isset($_SESSION['_created_at'])) {
        $_SESSION['_created_at'] = time();
    } elseif (time() - (int) $_SESSION['_created_at'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['_created_at'] = time();
    }
}

/**
 * Gera ou retorna o token CSRF da sessão atual.
 */
function tva_csrf_token(): string
{
    if (empty($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Verifica o token CSRF enviado via POST em tempo constante.
 */
function tva_verify_csrf(?string $submittedToken): bool
{
    if (!is_string($submittedToken) || $submittedToken === '') {
        return false;
    }
    $sessionToken = $_SESSION['_csrf_token'] ?? '';
    if (!is_string($sessionToken) || $sessionToken === '') {
        return false;
    }
    return hash_equals($sessionToken, $submittedToken);
}

/**
 * Valida URLs gerais (links externos/redes sociais) impedindo javascript:, data:, vbscript: etc.
 */
function safe_url(?string $url, array $allowedSchemes = ['http', 'https']): string
{
    $url = trim((string) $url);
    if ($url === '') {
        return '#';
    }

    // Permite caminho relativo interno seguro (ex: player-placeholder.php ou /sobre)
    if (!str_contains($url, ':') && !str_starts_with($url, '//')) {
        return preg_match('/^[a-zA-Z0-9\/._?=&-]+$/', $url) ? $url : '#';
    }

    $parts = parse_url($url);
    if ($parts === false || empty($parts['scheme'])) {
        return '#';
    }

    $scheme = strtolower($parts['scheme']);
    if (!in_array($scheme, $allowedSchemes, true)) {
        return '#';
    }

    return $url;
}

/**
 * Valida uma URL de iframe contra a allowlist configurada.
 */
function safe_iframe_url(string $url, array $allowedHosts, string $fallback = 'player-placeholder.php'): string
{
    $url = trim($url);
    if ($url === '' || $url === $fallback) {
        return $fallback;
    }

    $parts = parse_url($url);
    if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
        return $fallback;
    }

    $scheme = strtolower($parts['scheme']);
    $host   = strtolower($parts['host']);

    if ($scheme !== 'https') {
        return $fallback;
    }

    $normalizedAllowed = array_map('strtolower', $allowedHosts);
    if (!in_array($host, $normalizedAllowed, true)) {
        return $fallback;
    }

    return $url;
}

/**
 * Monta as URLs de incorporação e abertura externa do Google Maps a partir do endereço configurado.
 */
function tva_google_maps_urls(array $config): array
{
    $address = trim((string) ($config['contact']['address'] ?? ''));
    $city    = trim((string) ($config['site']['city'] ?? ''));

    $query = $address;
    if ($city !== '' && $address !== '' && stripos($address, 'São Paulo') === false) {
        $query .= ', ' . $city;
    } elseif ($query === '') {
        $query = $city !== '' ? $city : 'São Paulo - SP';
    }

    $defaultEmbedUrl = 'https://www.google.com/maps/embed?origin=mfe&pb=!1m2!2m1!1s' . urlencode($query);
    $customEmbedUrl  = trim((string) ($config['contact']['map_embed_url'] ?? ''));
    $allowedMapHosts = $config['contact']['allowed_map_hosts'] ?? ['www.google.com', 'maps.google.com'];

    $embedUrl = $customEmbedUrl !== ''
        ? safe_iframe_url($customEmbedUrl, $allowedMapHosts, $defaultEmbedUrl)
        : $defaultEmbedUrl;

    return [
        'query'        => $query,
        'embed_url'    => $embedUrl,
        'external_url' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query),
    ];
}

/**
 * Emite cabeçalhos HTTP de segurança e Content-Security-Policy (CSP).
 */
function tva_send_security_headers(array $config): void
{
    if (headers_sent()) {
        return;
    }

    header_remove('X-Powered-By');

    $allowedHosts = array_merge(
        $config['stream']['allowed_iframe_hosts'] ?? [],
        $config['contact']['allowed_map_hosts'] ?? ['www.google.com', 'maps.google.com']
    );
    $frameSources = ["'self'"];
    foreach ($allowedHosts as $host) {
        $host = strtolower(trim((string) $host));
        if ($host !== '' && preg_match('/^[a-z0-9.-]+$/', $host)) {
            $frameSources[] = 'https://' . $host;
        }
    }
    $frameSrcValue = implode(' ', array_unique($frameSources));

    $csp = implode('; ', [
        "default-src 'self'",
        "script-src 'self'",
        "style-src 'self'",
        "img-src 'self' data:",
        "font-src 'self'",
        "connect-src 'self'",
        "frame-src {$frameSrcValue}",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'self'",
    ]);

    header("Content-Security-Policy: {$csp}");
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header('Cross-Origin-Opener-Policy: same-origin');

    if (tva_is_https()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Sanitiza string removendo caracteres de controle invisíveis (mantendo quebras de linha se permitido).
 */
function tva_clean_text(?string $value, bool $multiline = false): string
{
    $value = trim((string) $value);
    if ($multiline) {
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        $value = preg_replace('/[^\P{C}\n]/u', '', $value) ?? '';
    } else {
        $value = preg_replace('/[\p{C}]/u', '', $value) ?? '';
    }
    return trim($value);
}

/**
 * Neutraliza prefixos de fórmula caso os registros sejam exportados para planilhas (CSV Injection).
 */
function tva_neutralize_formula(string $value): string
{
    if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $value;
    }
    return $value;
}

/**
 * Conta caracteres UTF-8 com fallback seguro mesmo sem a extensão mbstring.
 */
function tva_strlen(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    if (function_exists('iconv_strlen')) {
        $len = iconv_strlen($value, 'UTF-8');
        if ($len !== false) {
            return $len;
        }
    }
    return strlen((string) preg_replace('/[\x80-\xBF]/', '', $value));
}

/**
 * Converte texto UTF-8 (incluindo acentos em português) para minúsculas sem depender de mbstring.
 */
function tva_strtolower(string $value): string
{
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }
    $accents = [
        'Á' => 'á', 'À' => 'à', 'Â' => 'â', 'Ã' => 'ã', 'Ä' => 'ä',
        'É' => 'é', 'È' => 'è', 'Ê' => 'ê', 'Ë' => 'ë',
        'Í' => 'í', 'Ì' => 'ì', 'Î' => 'î', 'Ï' => 'ï',
        'Ó' => 'ó', 'Ò' => 'ò', 'Ô' => 'ô', 'Õ' => 'õ', 'Ö' => 'ö',
        'Ú' => 'ú', 'Ù' => 'ù', 'Û' => 'û', 'Ü' => 'ü',
        'Ç' => 'ç', 'Ñ' => 'ñ',
    ];
    return strtolower(strtr($value, $accents));
}

/**
 * Valida slug para rotas de detalhes (apenas letras minúsculas, números e hífen).
 */
function tva_sanitize_slug(?string $slug): string
{
    $slug = strtolower(trim((string) $slug));
    if (!preg_match('/^[a-z0-9-]{1,80}$/', $slug)) {
        return '';
    }
    return $slug;
}

/**
 * Limite de taxa por IP (arquivo com lock atômico) para evitar abuso/flood de formulários.
 */
function tva_check_rate_limit(string $action, int $maxAttempts, int $windowSeconds, string $secret): bool
{
    $dir = TVA_ROOT . '/storage/ratelimit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $key = hash_hmac('sha256', $action . '|' . $ip, $secret);
    $file = $dir . '/' . $key . '.json';

    $now = time();
    $fh = @fopen($file, 'c+');
    if ($fh === false) {
        return true; // Não bloqueia caso o sistema de arquivos esteja somente leitura
    }

    try {
        if (!flock($fh, LOCK_EX)) {
            return true;
        }

        $raw = stream_get_contents($fh);
        $timestamps = [];
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $timestamps = array_values(array_filter(
                    $decoded,
                    static fn ($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds
                ));
            }
        }

        if (count($timestamps) >= $maxAttempts) {
            return false;
        }

        $timestamps[] = $now;
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode($timestamps));
        fflush($fh);
        return true;
    } finally {
        flock($fh, LOCK_UN);
        fclose($fh);
    }
}

/**
 * Grava envio de contato em formato JSONL seguro dentro de storage/submissions.
 */
function tva_store_submission(array $record): bool
{
    $dir = TVA_ROOT . '/storage/submissions';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }

    $file = $dir . '/messages.jsonl';
    $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($line === false) {
        return false;
    }

    return file_put_contents($file, $line . "\n", FILE_APPEND | LOCK_EX) !== false;
}
