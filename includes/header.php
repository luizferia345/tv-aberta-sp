<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

$config = tva_site_config();
$siteName = $config['site']['name'];
$pageTitle = isset($pageTitle) && $pageTitle !== ''
    ? $pageTitle . ' — ' . $siteName
    : $siteName . ' — Ao Vivo e Programação';
$pageDescription = $pageDescription ?? $config['site']['description'];
$activeNav = $activeNav ?? 'home';
$liveSlot = tva_get_live_slot();
$currentProgramTitle = $liveSlot['current']['title'] ?? 'Programação TV Aberta SP';

$navItems = [
    'home'          => ['label' => 'Início', 'href' => 'index.php'],
    'sobre'         => ['label' => 'A TV', 'href' => 'sobre.php'],
    'programacao'   => ['label' => 'Programação', 'href' => 'programacao.php'],
    'noticias'      => ['label' => 'Notícias', 'href' => 'noticias.php'],
    'como-assistir' => ['label' => 'Como Assistir', 'href' => 'como-assistir.php'],
    'contato'       => ['label' => 'Fale Conosco', 'href' => 'contato.php'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#9E0B1C">
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <a class="skip-link" href="#conteudo-principal">Pular para o conteúdo principal</a>

    <!-- Faixa superior de transmissão -->
    <div class="broadcast-bar">
        <div class="container broadcast-bar__inner">
            <div class="broadcast-bar__live">
                <span class="live-dot" aria-hidden="true"></span>
                <span class="broadcast-bar__badge"><?= e($config['stream']['status_label']) ?></span>
                <span class="broadcast-bar__text">
                    No ar agora: <strong><?= e($currentProgramTitle) ?></strong>
                </span>
            </div>
            <div class="broadcast-bar__meta">
                <span><?= e($config['site']['city']) ?></span>
                <a href="index.php#ao-vivo" class="broadcast-bar__cta">Assistir agora</a>
            </div>
        </div>
    </div>

    <!-- Cabeçalho principal -->
    <header class="site-header" id="topo">
        <div class="container site-header__inner">
            <a href="index.php" class="brand" title="<?= e($siteName) ?> — Página Inicial">
                <span class="brand__logo-box">
                    <img src="imagens/logo.png" alt="<?= e($siteName) ?>" class="brand__logo" width="211" height="99">
                </span>
            </a>

            <button
                type="button"
                class="nav-toggle"
                id="nav-toggle"
                aria-expanded="false"
                aria-controls="main-nav"
                aria-label="Abrir menu de navegação"
            >
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
            </button>

            <nav class="main-nav" id="main-nav" aria-label="Navegação principal">
                <ul class="main-nav__list">
                    <?php foreach ($navItems as $key => $item): ?>
                        <?php $isActive = ($activeNav === $key); ?>
                        <li>
                            <a
                                href="<?= e($item['href']) ?>"
                                class="main-nav__link<?= $isActive ? ' is-active' : '' ?>"
                                <?= $isActive ? 'aria-current="page"' : '' ?>
                            >
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="index.php#ao-vivo" class="btn btn--primary btn--sm main-nav__live-btn">
                    <span class="live-dot" aria-hidden="true"></span>
                    TV Ao Vivo
                </a>
            </nav>
        </div>
    </header>

    <main id="conteudo-principal" class="site-main">
