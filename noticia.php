<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
$article = tva_find_news($slug);

if ($article === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $article['title'];
$pageDescription = $article['summary'];
$activeNav = 'noticias';

$otherNews = array_values(array_filter(
    tva_get_news(),
    static fn (array $n): bool => $n['slug'] !== $article['slug']
));
$otherNews = array_slice($otherNews, 0, 3);

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <a href="noticias.php">Notícias</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Comunicado</span>
        </nav>
        <div class="hero-badges">
            <span class="badge badge--crimson"><?= e($article['category']) ?></span>
            <time datetime="<?= e($article['date']) ?>" class="badge badge--subtle">
                <?= e(date('d/m/Y', strtotime($article['date']))) ?>
            </time>
        </div>
        <h1 class="page-hero__title"><?= e($article['title']) ?></h1>
        <p class="page-hero__lead"><?= e($article['summary']) ?></p>
        <p class="article-author">Por <?= e($article['author']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="two-col-layout">
            <article class="prose-block">
                <?php foreach ($article['body'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>

                <div class="inline-actions">
                    <a href="noticias.php" class="btn btn--outline">Voltar para Notícias</a>
                    <a href="index.php#ao-vivo" class="btn btn--primary">Assistir TV Ao Vivo</a>
                </div>
            </article>

            <aside class="info-panel">
                <h2 class="info-panel__title">Outras Publicações</h2>
                <ul class="sidebar-news-list">
                    <?php foreach ($otherNews as $other): ?>
                        <li>
                            <a href="noticia.php?slug=<?= e($other['slug']) ?>" class="sidebar-news-link">
                                <span class="sidebar-news-link__meta">
                                    <?= e($other['category']) ?> • <?= e(date('d/m/Y', strtotime($other['date']))) ?>
                                </span>
                                <span class="sidebar-news-link__title"><?= e($other['title']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="info-panel__cta">
                    <a href="contato.php?assunto=pauta#formulario-contato" class="btn btn--secondary btn--full">
                        Sugerir uma Pauta
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
