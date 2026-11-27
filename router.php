<?php
declare(strict_types=1);

/**
 * Roteador de desenvolvimento local para `php -S 127.0.0.1:8000 router.php`.
 * Replica as regras de bloqueio e URLs amigáveis do .htaccess.
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$normalized = '/' . ltrim($uriPath, '/');

// Bloquear acesso direto a diretórios e arquivos internos
$blockedPrefixes = [
    '/app/',
    '/config/',
    '/data/',
    '/includes/',
    '/storage/',
    '/.',
];

foreach ($blockedPrefixes as $prefix) {
    if (str_starts_with($normalized, $prefix)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        echo '403 Forbidden';
        return true;
    }
}

if (preg_match('/\.(md|json|jsonl|log|htaccess|env|ini)$/i', $normalized)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo '403 Forbidden';
    return true;
}

$docRoot = __DIR__;
$targetFile = realpath($docRoot . $normalized);

// Impedir traversal fora da raiz
if ($targetFile !== false && str_starts_with($targetFile, realpath($docRoot) . DIRECTORY_SEPARATOR)) {
    if (is_file($targetFile)) {
        // Deixa o servidor embutido servir arquivos estáticos ou PHP existentes
        if (str_ends_with($targetFile, '.php')) {
            require $targetFile;
            return true;
        }
        return false;
    }
}

// Rota raiz
if ($normalized === '/') {
    require $docRoot . '/index.php';
    return true;
}

// URL amigável sem extensão .php (whitelist estrita)
$slug = trim($normalized, '/');
$allowedPages = [
    'index',
    'sobre',
    'programacao',
    'programas',
    'programa',
    'noticias',
    'noticia',
    'como-assistir',
    'contato',
    'privacidade',
    'player-placeholder',
];

if (in_array($slug, $allowedPages, true)) {
    require $docRoot . '/' . $slug . '.php';
    return true;
}

http_response_code(404);
require $docRoot . '/404.php';
return true;
