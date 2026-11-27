<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$config = tva_site_config();
$pageTitle = 'Como Assistir';
$pageDescription = 'Veja os canais na TV por assinatura e como acompanhar o sinal ao vivo da TV Aberta São Paulo na internet.';
$activeNav = 'como-assistir';
$channels = $config['channels'] ?? [];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Como Assistir</span>
        </nav>
        <span class="eyebrow">Sintonia &amp; Streaming</span>
        <h1 class="page-hero__title">Como Assistir à TV Aberta São Paulo</h1>
        <p class="page-hero__lead">
            Acompanhe nossa grade gratuitamente na página inicial pelo navegador ou sintonize na grade de canais públicos e comunitários das operadoras na capital.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cards-grid cards-grid--3">
            <?php foreach ($channels as $ch): ?>
                <article class="card card--channel">
                    <span class="badge badge--crimson"><?= e($ch['region']) ?></span>
                    <h2 class="card__title"><?= e($ch['operator']) ?></h2>
                    <p class="channel-number"><?= e($ch['channel']) ?></p>
                    <p class="card__desc"><?= e($ch['description']) ?></p>
                    <div class="card__footer">
                        <a href="index.php#ao-vivo" class="link-arrow">Abrir player online</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--tinted">
    <div class="container">
        <div class="two-col-layout">
            <div class="prose-block">
                <h2>Dicas para assistir com melhor qualidade</h2>
                <ul class="check-list">
                    <li><strong>Pelo celular ou computador:</strong> acesse a página inicial e utilize o player ao vivo em modo normal ou Modo Teatro.</li>
                    <li><strong>Na Smart TV:</strong> abra o navegador da televisão ou espelhe a tela do celular via Chromecast / AirPlay.</li>
                    <li><strong>Na TV por assinatura:</strong> consulte o guia eletrônico (EPG) na numeração de canais comunitários da sua operadora em São Paulo.</li>
                    <li><strong>Sinal travando?</strong> clique em "Recarregar Player" na página inicial ou verifique extensões bloqueadoras de script.</li>
                </ul>
            </div>

            <aside class="info-panel">
                <h2 class="info-panel__title">Canal fora do ar na operadora?</h2>
                <p>
                    Se você notar instabilidade no sinal da sua operadora ou no streaming online, informe o bairro, operadora e horário para nossa equipe técnica verificar.
                </p>
                <div class="info-panel__cta">
                    <a href="contato.php?assunto=suporte#formulario-contato" class="btn btn--primary btn--full">
                        Reportar Problema Técnico
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
