<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
$program = tva_find_program($slug);

if ($program === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $program['title'];
$pageDescription = $program['summary'];
$activeNav = 'programas';

$relatedPrograms = array_values(array_filter(
    tva_get_programs(),
    static fn (array $p): bool => $p['slug'] !== $program['slug']
));
$relatedPrograms = array_slice($relatedPrograms, 0, 3);

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <a href="programas.php">Programas</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($program['title']) ?></span>
        </nav>
        <div class="hero-badges">
            <span class="badge badge--crimson"><?= e($program['category']) ?></span>
            <span class="badge badge--subtle"><?= e($program['accent']) ?></span>
        </div>
        <h1 class="page-hero__title"><?= e($program['title']) ?></h1>
        <p class="page-hero__lead"><?= e($program['summary']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="two-col-layout">
            <article class="prose-block">
                <h2>Sobre a Atração</h2>
                <?php foreach ($program['description'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>

                <?php if (!empty($program['topics'])): ?>
                    <h3>Temas Abordados</h3>
                    <div class="tag-cloud">
                        <?php foreach ($program['topics'] as $topic): ?>
                            <span class="tag-chip"><?= e($topic) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="inline-actions">
                    <a href="index.php#ao-vivo" class="btn btn--primary">Assistir TV Ao Vivo</a>
                    <a href="programacao.php" class="btn btn--outline">Ver Grade Completa</a>
                </div>
            </article>

            <aside class="info-panel">
                <h2 class="info-panel__title">Ficha Técnica</h2>
                <dl class="spec-list">
                    <div>
                        <dt>Horário de Exibição</dt>
                        <dd><?= e($program['schedule']) ?></dd>
                    </div>
                    <div>
                        <dt>Categoria</dt>
                        <dd><?= e($program['category']) ?></dd>
                    </div>
                    <div>
                        <dt>Apresentação / Núcleo</dt>
                        <dd><?= e($program['presenter']) ?></dd>
                    </div>
                    <div>
                        <dt>Participação do Público</dt>
                        <dd>Envie sugestões de pauta para a equipe do programa.</dd>
                    </div>
                </dl>
                <div class="info-panel__cta">
                    <a href="contato.php?assunto=pauta#formulario-contato" class="btn btn--secondary btn--full">
                        Enviar Sugestão de Pauta
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section--tinted">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Continue Explorando</span>
                <h2 class="section-title">Outros Programas da Casa</h2>
            </div>
            <a href="programas.php" class="btn btn--outline btn--sm">Catálogo completo</a>
        </div>

        <div class="cards-grid cards-grid--3">
            <?php foreach ($relatedPrograms as $rel): ?>
                <article class="card card--program">
                    <div class="card__top">
                        <span class="badge badge--crimson"><?= e($rel['category']) ?></span>
                        <span class="card__tag"><?= e($rel['accent']) ?></span>
                    </div>
                    <h3 class="card__title">
                        <a href="programa.php?slug=<?= e($rel['slug']) ?>">
                            <?= e($rel['title']) ?>
                        </a>
                    </h3>
                    <p class="card__meta"><?= e($rel['schedule']) ?></p>
                    <p class="card__desc"><?= e($rel['summary']) ?></p>
                    <div class="card__footer">
                        <a href="programa.php?slug=<?= e($rel['slug']) ?>" class="link-arrow">Conhecer programa</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
