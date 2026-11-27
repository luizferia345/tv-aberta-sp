<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$config = tva_site_config();
$pageTitle = 'Ao Vivo e Programação';
$activeNav = 'home';

$liveIframeUrl = safe_iframe_url(
    (string) ($config['stream']['live_iframe_url'] ?? 'player-placeholder.php'),
    $config['stream']['allowed_iframe_hosts'] ?? []
);

$liveSlot = tva_get_live_slot();
$programs = tva_get_programs();
$featuredPrograms = array_values(array_filter(
    $programs,
    static fn (array $p): bool => !empty($p['featured'])
));
$newsList = array_slice(tva_get_news(), 0, 3);
$channels = $config['channels'] ?? [];

require __DIR__ . '/includes/header.php';
?>

<section class="hero-live" id="ao-vivo" aria-labelledby="titulo-ao-vivo">
    <div class="container">
        <div class="hero-live__header">
            <div>
                <span class="eyebrow">
                    <span class="live-dot" aria-hidden="true"></span>
                    Transmissão Oficial 24h • <?= e($config['site']['city']) ?>
                </span>
                <h1 id="titulo-ao-vivo" class="hero-live__title">
                    TV Aberta São Paulo <span class="text-accent">Ao Vivo</span>
                </h1>
            </div>
            <div class="hero-live__controls">
                <button type="button" class="btn btn--ghost btn--sm" id="toggle-theater" aria-pressed="false">
                    Modo Teatro
                </button>
                <button type="button" class="btn btn--ghost btn--sm" id="reload-player">
                    Recarregar Player
                </button>
                <a href="como-assistir.php" class="btn btn--outline btn--sm">
                    Sintonizar na TV
                </a>
            </div>
        </div>

        <div class="hero-live__grid" id="live-stage">
            <!-- Player Iframe sempre visível na página inicial -->
            <div class="player-card">
                <div class="player-frame">
                    <iframe
                        id="tv-live-iframe"
                        src="<?= e($liveIframeUrl) ?>"
                        title="<?= e($config['stream']['iframe_title']) ?>"
                        allow="autoplay; fullscreen; picture-in-picture; encrypted-media"
                        allowfullscreen
                        referrerpolicy="strict-origin-when-cross-origin"
                        loading="eager"
                    ></iframe>
                </div>
                <div class="player-card__footer">
                    <div class="player-card__status">
                        <span class="status-pill">
                            <span class="live-dot" aria-hidden="true"></span>
                            Sinal Digital Online
                        </span>
                        <span class="player-card__hint">
                            <?= e($config['stream']['fallback_message']) ?>
                        </span>
                    </div>
                    <a href="contato.php?assunto=suporte#formulario-contato" class="player-card__report">
                        Reportar problema no sinal
                    </a>
                </div>
            </div>

            <!-- Painel lateral: No ar agora & A seguir -->
            <aside class="live-sidebar" aria-label="Grade em tempo real">
                <div class="now-playing-card">
                    <div class="now-playing-card__head">
                        <span class="badge badge--live">No Ar Agora</span>
                        <span class="now-playing-card__day"><?= e($liveSlot['day_label']) ?></span>
                    </div>
                    <?php if (!empty($liveSlot['current'])): ?>
                        <?php $cur = $liveSlot['current']; ?>
                        <h2 class="now-playing-card__title"><?= e($cur['title']) ?></h2>
                        <p class="now-playing-card__time">
                            <?= e($cur['start']) ?> às <?= e($cur['end']) ?> • <?= e($cur['category']) ?>
                        </p>
                        <?php if (!empty($cur['slug'])): ?>
                            <a href="programa.php?slug=<?= e($cur['slug']) ?>" class="link-arrow">
                                Ver detalhes do programa
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="up-next-card">
                    <span class="badge badge--subtle">A Seguir</span>
                    <?php if (!empty($liveSlot['next'])): ?>
                        <?php $nxt = $liveSlot['next']; ?>
                        <h3 class="up-next-card__title"><?= e($nxt['title']) ?></h3>
                        <p class="up-next-card__time">
                            <?= e($nxt['start']) ?> às <?= e($nxt['end']) ?> • <?= e($nxt['category']) ?>
                        </p>
                    <?php endif; ?>
                    <div class="up-next-card__actions">
                        <a href="programacao.php" class="btn btn--secondary btn--full">
                            Grade Completa da Semana
                        </a>
                        <a href="contato.php?assunto=produtor#formulario-contato" class="btn btn--outline btn--full">
                            Exiba seu Programa
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Destaques da Programação -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Nossa Programação</span>
                <h2 class="section-title">Programas em Destaque</h2>
            </div>
            <a href="programas.php" class="btn btn--outline btn--sm">Ver todos os programas</a>
        </div>

        <div class="cards-grid cards-grid--4">
            <?php foreach ($featuredPrograms as $program): ?>
                <article class="card card--program">
                    <div class="card__top">
                        <span class="badge badge--crimson"><?= e($program['category']) ?></span>
                        <span class="card__tag"><?= e($program['accent']) ?></span>
                    </div>
                    <h3 class="card__title">
                        <a href="programa.php?slug=<?= e($program['slug']) ?>">
                            <?= e($program['title']) ?>
                        </a>
                    </h3>
                    <p class="card__meta"><?= e($program['schedule']) ?></p>
                    <p class="card__desc"><?= e($program['summary']) ?></p>
                    <div class="card__footer">
                        <a href="programa.php?slug=<?= e($program['slug']) ?>" class="link-arrow">
                            Conhecer programa
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Como Assistir -->
<section class="section section--tinted">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Multiplataforma</span>
                <h2 class="section-title">Onde Assistir à TV Aberta São Paulo</h2>
            </div>
            <a href="como-assistir.php" class="btn btn--outline btn--sm">Guia completo de sintonia</a>
        </div>

        <div class="cards-grid cards-grid--3">
            <?php foreach ($channels as $ch): ?>
                <article class="card card--channel">
                    <span class="badge badge--subtle"><?= e($ch['region']) ?></span>
                    <h3 class="card__title"><?= e($ch['operator']) ?></h3>
                    <p class="channel-number"><?= e($ch['channel']) ?></p>
                    <p class="card__desc"><?= e($ch['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Notícias e Comunicados -->
<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Informação &amp; Comunidade</span>
                <h2 class="section-title">Últimas Notícias e Comunicados</h2>
            </div>
            <a href="noticias.php" class="btn btn--outline btn--sm">Todas as notícias</a>
        </div>

        <div class="cards-grid cards-grid--3">
            <?php foreach ($newsList as $item): ?>
                <article class="card card--news">
                    <div class="card__top">
                        <span class="badge badge--crimson"><?= e($item['category']) ?></span>
                        <time datetime="<?= e($item['date']) ?>" class="card__date">
                            <?= e(date('d/m/Y', strtotime($item['date']))) ?>
                        </time>
                    </div>
                    <h3 class="card__title">
                        <a href="noticia.php?slug=<?= e($item['slug']) ?>">
                            <?= e($item['title']) ?>
                        </a>
                    </h3>
                    <p class="card__desc"><?= e($item['summary']) ?></p>
                    <div class="card__footer">
                        <a href="noticia.php?slug=<?= e($item['slug']) ?>" class="link-arrow">
                            Ler comunicado completo
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Banner Institucional CTA -->
<section class="section section--cta">
    <div class="container">
        <div class="cta-banner">
            <div class="cta-banner__content">
                <span class="eyebrow">Espaço Democrático na Televisão</span>
                <h2 class="cta-banner__title">Produza e exiba o seu conteúdo na TV Aberta São Paulo</h2>
                <p class="cta-banner__text">
                    Associações, coletivos culturais, comunicadores independentes e projetos sociais podem apresentar propostas para integrar a grade da emissora.
                </p>
            </div>
            <div class="cta-banner__actions">
                <a href="contato.php?assunto=produtor#formulario-contato" class="btn btn--light">
                    Enviar Proposta de Programa
                </a>
                <a href="sobre.php" class="btn btn--ghost-light">
                    Conheça a Emissora
                </a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
