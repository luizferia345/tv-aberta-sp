<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Notícias e Comunicados';
$pageDescription = 'Fique por dentro das novidades, comunicados institucionais e ações comunitárias da TV Aberta São Paulo.';
$activeNav = 'noticias';

$allNews = tva_get_news();
$categories = tva_get_news_categories();

$selectedCategory = tva_clean_text($_GET['categoria'] ?? '');
$searchQuery = tva_clean_text($_GET['q'] ?? '');

if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $selectedCategory = '';
}

$filteredNews = array_values(array_filter(
    $allNews,
    static function (array $item) use ($selectedCategory, $searchQuery): bool {
        if ($selectedCategory !== '' && $item['category'] !== $selectedCategory) {
            return false;
        }
        if ($searchQuery !== '') {
            $haystack = tva_strtolower($item['title'] . ' ' . $item['summary'] . ' ' . $item['category'] . ' ' . $item['author']);
            if (!str_contains($haystack, tva_strtolower($searchQuery))) {
                return false;
            }
        }
        return true;
    }
));

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Notícias</span>
        </nav>
        <span class="eyebrow">Comunicação &amp; Acervo</span>
        <h1 class="page-hero__title">Notícias e Comunicados</h1>
        <p class="page-hero__lead">
            Acompanhe chamadas de programação, novidades da emissora e destaques dos bairros de São Paulo.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="filter-bar" method="get" action="noticias.php" data-live-filter-form="news">
            <div class="filter-pills" role="group" aria-label="Filtrar por editoria">
                <a
                    href="noticias.php<?= $searchQuery !== '' ? '?q=' . urlencode($searchQuery) : '' ?>"
                    class="filter-pill<?= $selectedCategory === '' ? ' is-active' : '' ?>"
                    data-filter-cat=""
                >
                    Todas
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a
                        href="noticias.php?categoria=<?= urlencode($cat) ?><?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>"
                        class="filter-pill<?= $selectedCategory === $cat ? ' is-active' : '' ?>"
                        data-filter-cat="<?= e($cat) ?>"
                    >
                        <?= e($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="search-inline">
                <label for="news-search" class="sr-only">Buscar notícia</label>
                <input
                    type="search"
                    id="news-search"
                    name="q"
                    value="<?= e($searchQuery) ?>"
                    class="input-control"
                    placeholder="Buscar comunicado ou tema..."
                    data-filter-input="news"
                >
                <?php if ($selectedCategory !== ''): ?>
                    <input type="hidden" name="categoria" value="<?= e($selectedCategory) ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn--primary btn--sm">Buscar</button>
            </div>
        </form>

        <div class="cards-grid cards-grid--2" id="news-grid">
            <?php foreach ($filteredNews as $item): ?>
                <article
                    class="card card--news"
                    data-filter-item="news"
                    data-category="<?= e($item['category']) ?>"
                    data-search="<?= e(tva_strtolower($item['title'] . ' ' . $item['summary'] . ' ' . $item['category'] . ' ' . $item['author'])) ?>"
                >
                    <div class="card__top">
                        <span class="badge badge--crimson"><?= e($item['category']) ?></span>
                        <time datetime="<?= e($item['date']) ?>" class="card__date">
                            <?= e(date('d/m/Y', strtotime($item['date']))) ?>
                        </time>
                    </div>
                    <h2 class="card__title">
                        <a href="noticia.php?slug=<?= e($item['slug']) ?>">
                            <?= e($item['title']) ?>
                        </a>
                    </h2>
                    <p class="card__desc"><?= e($item['summary']) ?></p>
                    <div class="card__footer">
                        <span class="card__presenter"><?= e($item['author']) ?></span>
                        <a href="noticia.php?slug=<?= e($item['slug']) ?>" class="link-arrow">
                            Ler matéria completa
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="empty-state<?= empty($filteredNews) ? '' : ' is-hidden' ?>" id="news-empty">
            Nenhuma notícia encontrada para os filtros selecionados.
        </p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
