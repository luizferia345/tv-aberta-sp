<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Programas';
$pageDescription = 'Explore todos os programas jornalísticos, culturais, esportivos e comunitários da TV Aberta São Paulo.';
$activeNav = 'programas';

$allPrograms = tva_get_programs();
$categories = tva_get_program_categories();

$selectedCategory = tva_clean_text($_GET['categoria'] ?? '');
$searchQuery = tva_clean_text($_GET['q'] ?? '');

if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $selectedCategory = '';
}

$filteredPrograms = array_values(array_filter(
    $allPrograms,
    static function (array $p) use ($selectedCategory, $searchQuery): bool {
        if ($selectedCategory !== '' && $p['category'] !== $selectedCategory) {
            return false;
        }
        if ($searchQuery !== '') {
            $haystack = tva_strtolower($p['title'] . ' ' . $p['summary'] . ' ' . $p['category'] . ' ' . $p['presenter']);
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
            <span aria-current="page">Programas</span>
        </nav>
        <span class="eyebrow">Catálogo Completo</span>
        <h1 class="page-hero__title">Programas da TV Aberta São Paulo</h1>
        <p class="page-hero__lead">
            Conheça as atrações produzidas em parceria com jornalistas, coletivos culturais e produtores independentes da capital.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form class="filter-bar" method="get" action="programas.php" data-live-filter-form="programs">
            <div class="filter-pills" role="group" aria-label="Filtrar por categoria">
                <a
                    href="programas.php<?= $searchQuery !== '' ? '?q=' . urlencode($searchQuery) : '' ?>"
                    class="filter-pill<?= $selectedCategory === '' ? ' is-active' : '' ?>"
                    data-filter-cat=""
                >
                    Todos
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a
                        href="programas.php?categoria=<?= urlencode($cat) ?><?= $searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '' ?>"
                        class="filter-pill<?= $selectedCategory === $cat ? ' is-active' : '' ?>"
                        data-filter-cat="<?= e($cat) ?>"
                    >
                        <?= e($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="search-inline">
                <label for="program-search" class="sr-only">Buscar programa</label>
                <input
                    type="search"
                    id="program-search"
                    name="q"
                    value="<?= e($searchQuery) ?>"
                    class="input-control"
                    placeholder="Buscar programa por título ou tema..."
                    data-filter-input="programs"
                >
                <?php if ($selectedCategory !== ''): ?>
                    <input type="hidden" name="categoria" value="<?= e($selectedCategory) ?>">
                <?php endif; ?>
                <button type="submit" class="btn btn--primary btn--sm">Buscar</button>
            </div>
        </form>

        <div class="cards-grid cards-grid--3" id="programs-grid">
            <?php foreach ($filteredPrograms as $program): ?>
                <article
                    class="card card--program"
                    data-filter-item="programs"
                    data-category="<?= e($program['category']) ?>"
                    data-search="<?= e(tva_strtolower($program['title'] . ' ' . $program['summary'] . ' ' . $program['category'] . ' ' . $program['presenter'])) ?>"
                >
                    <div class="card__top">
                        <span class="badge badge--crimson"><?= e($program['category']) ?></span>
                        <span class="card__tag"><?= e($program['accent']) ?></span>
                    </div>
                    <h2 class="card__title">
                        <a href="programa.php?slug=<?= e($program['slug']) ?>">
                            <?= e($program['title']) ?>
                        </a>
                    </h2>
                    <p class="card__meta"><?= e($program['schedule']) ?></p>
                    <p class="card__desc"><?= e($program['summary']) ?></p>
                    <div class="card__footer">
                        <span class="card__presenter"><?= e($program['presenter']) ?></span>
                        <a href="programa.php?slug=<?= e($program['slug']) ?>" class="link-arrow">
                            Abrir página
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="empty-state<?= empty($filteredPrograms) ? '' : ' is-hidden' ?>" id="programs-empty">
            Nenhum programa encontrado para os critérios selecionados.
        </p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
