<?php
declare(strict_types=1);

/**
 * Gerador de build estático para visualização do portal no GitHub Pages (portfólio temporário).
 * Renderiza todas as páginas PHP (incluindo programas e notícias individuais) em HTML estático
 * na pasta dist/, preservando assets e interatividade client-side.
 */

$root = dirname(__DIR__);
$dist = $root . DIRECTORY_SEPARATOR . 'dist';

function removeDir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }
    rmdir($dir);
}

function copyDir(string $src, string $dst, array $excludeExtensions = []): void
{
    if (!is_dir($dst)) {
        mkdir($dst, 0775, true);
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($items as $item) {
        $ext = strtolower(pathinfo($item->getFilename(), PATHINFO_EXTENSION));
        if (!$item->isDir() && in_array($ext, $excludeExtensions, true)) {
            continue;
        }
        $rel = substr($item->getPathname(), strlen($src) + 1);
        $target = $dst . DIRECTORY_SEPARATOR . $rel;
        if ($item->isDir()) {
            if (!is_dir($target)) {
                mkdir($target, 0775, true);
            }
        } else {
            copy($item->getPathname(), $target);
        }
    }
}

function renderPhpPage(string $phpFile, array $getParams = []): string
{
    $phpBinary = PHP_BINARY;
    $queryJson = json_encode($getParams, JSON_UNESCAPED_UNICODE);

    $runner = <<<'PHP'
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['HTTP_HOST'] = 'luizferia345.github.io';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_GET = json_decode($argv[2] ?? '{}', true) ?: [];
ob_start();
require $argv[1];
$out = ob_get_clean();
echo $out;
PHP;

    $cmd = escapeshellarg($phpBinary)
        . ' -d display_errors=0 -d error_reporting=0 -r '
        . escapeshellarg($runner)
        . ' -- '
        . escapeshellarg($phpFile)
        . ' '
        . escapeshellarg($queryJson);

    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $process = proc_open($cmd, $descriptors, $pipes, dirname($phpFile));
    if (!is_resource($process)) {
        throw new RuntimeException("Falha ao renderizar {$phpFile}");
    }

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    $exitCode = proc_close($process);
    if ($exitCode !== 0) {
        throw new RuntimeException("Erro ao renderizar {$phpFile} (código {$exitCode}): {$stderr}");
    }

    return (string) $stdout;
}

function rewriteHtmlForStatic(string $html, bool $isContactPage = false): string
{
    // Links com slug para páginas estáticas planas
    $html = preg_replace('/programa\.php\?slug=([a-z0-9\-]+)/i', 'programa-$1.html', $html);
    $html = preg_replace('/noticia\.php\?slug=([a-z0-9\-]+)/i', 'noticia-$1.html', $html);

    // Links de programação com dia
    $html = preg_replace('/programacao\.php\?dia=([a-z]+)/i', 'programacao.html?dia=$1', $html);

    // Links de contato com query string
    $html = preg_replace('/contato\.php\?[^"#\']+((?:#[^"\']*)?)/i', 'contato.html$1', $html);

    // Demais páginas .php -> .html
    $pages = [
        'index',
        'sobre',
        'programacao',
        'programas',
        'noticias',
        'como-assistir',
        'contato',
        'privacidade',
        'player-placeholder',
        '404',
    ];
    foreach ($pages as $page) {
        $html = preg_replace('/\b' . preg_quote($page, '/') . '\.php\b/', $page . '.html', $html);
    }

    // Aviso amigável no formulário de contato em modo estático (GitHub Pages não processa POST PHP)
    if ($isContactPage) {
        $notice = '<div class="alert alert--info" role="status" style="margin-bottom:1.25rem;">'
            . '<strong>Modo Portfólio (GitHub Pages):</strong> Esta é uma versão estática apenas para visualização. '
            . 'O envio real do formulário funciona na versão PHP com servidor.'
            . '</div>';
        $html = preg_replace(
            '/(<form\b[^>]*method="post"[^>]*>)/i',
            $notice . "\n$1",
            $html,
            1
        );
        $html = preg_replace(
            '/(<form\b[^>]*action=")[^"]*(")/i',
            '$1#formulario-contato$2 onsubmit="event.preventDefault(); alert(\'Prévia estática de portfólio: o envio real do formulário está ativo na versão PHP.\');"',
            $html,
            1
        );
    }

    return $html;
}

// 1. Limpa e prepara dist/
removeDir($dist);
mkdir($dist, 0775, true);

// 2. Carrega dados de programas e notícias
define('TVA_APP_ACCESS', true);
$programs = require $root . '/data/programs.php';
$newsList = require $root . '/data/news.php';

// 3. Renderiza páginas principais
$staticPages = [
    'index.php'              => 'index.html',
    'sobre.php'              => 'sobre.html',
    'programacao.php'        => 'programacao.html',
    'programas.php'          => 'programas.html',
    'noticias.php'           => 'noticias.html',
    'como-assistir.php'      => 'como-assistir.html',
    'contato.php'            => 'contato.html',
    'privacidade.php'        => 'privacidade.html',
    'player-placeholder.php' => 'player-placeholder.html',
    '404.php'                => '404.html',
];

$generatedCount = 0;
foreach ($staticPages as $src => $out) {
    $html = renderPhpPage($root . DIRECTORY_SEPARATOR . $src);
    $html = rewriteHtmlForStatic($html, $src === 'contato.php');
    file_put_contents($dist . DIRECTORY_SEPARATOR . $out, $html);
    $generatedCount++;
}

// 4. Renderiza páginas individuais de programas
foreach ($programs as $program) {
    $slug = (string) ($program['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $html = renderPhpPage($root . DIRECTORY_SEPARATOR . 'programa.php', ['slug' => $slug]);
    $html = rewriteHtmlForStatic($html);
    file_put_contents($dist . DIRECTORY_SEPARATOR . "programa-{$slug}.html", $html);
    $generatedCount++;
}

// 5. Renderiza páginas individuais de notícias
foreach ($newsList as $item) {
    $slug = (string) ($item['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $html = renderPhpPage($root . DIRECTORY_SEPARATOR . 'noticia.php', ['slug' => $slug]);
    $html = rewriteHtmlForStatic($html);
    file_put_contents($dist . DIRECTORY_SEPARATOR . "noticia-{$slug}.html", $html);
    $generatedCount++;
}

// 6. Copia assets e imagens (excluindo planilhas .xlsx)
copyDir($root . DIRECTORY_SEPARATOR . 'assets', $dist . DIRECTORY_SEPARATOR . 'assets');
copyDir($root . DIRECTORY_SEPARATOR . 'imagens', $dist . DIRECTORY_SEPARATOR . 'imagens', ['xlsx', 'xls']);

// 7. Ajusta history.replaceState no main.js da versão estática
$distMainJs = $dist . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . 'main.js';
if (is_file($distMainJs)) {
    $js = (string) file_get_contents($distMainJs);
    $js = str_replace('programacao.php?dia=', 'programacao.html?dia=', $js);
    file_put_contents($distMainJs, $js);
}

// 8. Cria .nojekyll para GitHub Pages
file_put_contents($dist . DIRECTORY_SEPARATOR . '.nojekyll', '');

echo "Build estático concluído com sucesso! {$generatedCount} páginas HTML geradas em dist/.\n";
