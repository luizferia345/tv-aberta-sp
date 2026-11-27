<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$pageTitle = 'Grade de Programação';
$pageDescription = 'Confira os horários diários dos programas da TV Aberta São Paulo de segunda a domingo.';
$activeNav = 'programacao';

$schedule = tva_get_schedule();
$liveSlot = tva_get_live_slot();

$requestedDay = strtolower(trim((string) ($_GET['dia'] ?? '')));
$activeDay = array_key_exists($requestedDay, $schedule) ? $requestedDay : $liveSlot['day_key'];
$nowTime = date('H:i');

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Programação</span>
        </nav>
        <span class="eyebrow">Grade Semanal • Horário de Brasília</span>
        <h1 class="page-hero__title">Programação da TV Aberta São Paulo</h1>
        <p class="page-hero__lead">
            Acompanhe os horários de exibição ao longo da semana. Hoje (<?= e($liveSlot['day_label']) ?>), às <?= e($nowTime) ?>, está no ar:
            <strong><?= e($liveSlot['current']['title'] ?? '') ?></strong>.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="schedule-toolbar">
            <div class="day-tabs" role="tablist" aria-label="Dias da semana">
                <?php foreach ($schedule as $dayKey => $dayData): ?>
                    <?php $isDayActive = ($dayKey === $activeDay); ?>
                    <a
                        href="programacao.php?dia=<?= e($dayKey) ?>"
                        class="day-tab<?= $isDayActive ? ' is-active' : '' ?>"
                        role="tab"
                        aria-selected="<?= $isDayActive ? 'true' : 'false' ?>"
                        data-day-tab="<?= e($dayKey) ?>"
                    >
                        <span class="day-tab__short"><?= e($dayData['short']) ?></span>
                        <span class="day-tab__full"><?= e($dayData['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="search-box">
                <label for="schedule-search" class="sr-only">Filtrar programação</label>
                <input
                    type="search"
                    id="schedule-search"
                    class="input-control"
                    placeholder="Buscar programa ou categoria na grade..."
                    autocomplete="off"
                >
            </div>
        </div>

        <?php foreach ($schedule as $dayKey => $dayData): ?>
            <?php $isDayPanelActive = ($dayKey === $activeDay); ?>
            <div
                class="schedule-panel<?= $isDayPanelActive ? ' is-active' : '' ?>"
                id="panel-<?= e($dayKey) ?>"
                data-day-panel="<?= e($dayKey) ?>"
                role="tabpanel"
            >
                <div class="schedule-panel__header">
                    <h2><?= e($dayData['label']) ?></h2>
                    <a href="index.php#ao-vivo" class="btn btn--primary btn--sm">Assistir ao vivo agora</a>
                </div>

                <div class="schedule-list">
                    <?php foreach ($dayData['slots'] as $slot): ?>
                        <?php
                        $isNow = ($dayKey === $liveSlot['day_key'])
                            && ($nowTime >= $slot['start'] && $nowTime < $slot['end']);
                        ?>
                        <article
                            class="schedule-row<?= $isNow ? ' is-now' : '' ?>"
                            data-schedule-item
                            data-search="<?= e(tva_strtolower($slot['title'] . ' ' . $slot['category'])) ?>"
                        >
                            <div class="schedule-row__time">
                                <span class="schedule-row__clock"><?= e($slot['start']) ?> – <?= e($slot['end']) ?></span>
                                <?php if ($isNow): ?>
                                    <span class="badge badge--live">No Ar Agora</span>
                                <?php elseif (!empty($slot['live'])): ?>
                                    <span class="badge badge--crimson">Ao Vivo</span>
                                <?php else: ?>
                                    <span class="badge badge--subtle">Exibição</span>
                                <?php endif; ?>
                            </div>
                            <div class="schedule-row__body">
                                <h3 class="schedule-row__title"><?= e($slot['title']) ?></h3>
                                <span class="schedule-row__cat"><?= e($slot['category']) ?></span>
                            </div>
                            <div class="schedule-row__action">
                                <?php if (!empty($slot['slug'])): ?>
                                    <a href="programa.php?slug=<?= e($slot['slug']) ?>" class="btn btn--outline btn--sm">
                                        Sobre o programa
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <p class="empty-state is-hidden" id="schedule-empty">
            Nenhum programa encontrado na grade para o termo digitado.
        </p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
