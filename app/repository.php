<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

function tva_get_programs(): array
{
    $data = require TVA_ROOT . '/data/programs.php';
    return is_array($data) ? $data : [];
}

function tva_find_program(string $slug): ?array
{
    $cleanSlug = tva_sanitize_slug($slug);
    if ($cleanSlug === '') {
        return null;
    }
    foreach (tva_get_programs() as $program) {
        if (($program['slug'] ?? '') === $cleanSlug) {
            return $program;
        }
    }
    return null;
}

function tva_get_program_categories(): array
{
    $categories = [];
    foreach (tva_get_programs() as $program) {
        if (!empty($program['category'])) {
            $categories[] = $program['category'];
        }
    }
    $categories = array_values(array_unique($categories));
    sort($categories);
    return $categories;
}

function tva_get_schedule(): array
{
    $data = require TVA_ROOT . '/data/schedule.php';
    return is_array($data) ? $data : [];
}

function tva_get_news(): array
{
    $data = require TVA_ROOT . '/data/news.php';
    return is_array($data) ? $data : [];
}

function tva_find_news(string $slug): ?array
{
    $cleanSlug = tva_sanitize_slug($slug);
    if ($cleanSlug === '') {
        return null;
    }
    foreach (tva_get_news() as $item) {
        if (($item['slug'] ?? '') === $cleanSlug) {
            return $item;
        }
    }
    return null;
}

function tva_get_news_categories(): array
{
    $categories = [];
    foreach (tva_get_news() as $item) {
        if (!empty($item['category'])) {
            $categories[] = $item['category'];
        }
    }
    $categories = array_values(array_unique($categories));
    sort($categories);
    return $categories;
}

/**
 * Identifica o programa em exibição agora e o próximo programa com base no horário de São Paulo.
 */
function tva_get_live_slot(): array
{
    $schedule = tva_get_schedule();
    $dayMap = [
        1 => 'seg',
        2 => 'ter',
        3 => 'qua',
        4 => 'qui',
        5 => 'sex',
        6 => 'sab',
        7 => 'dom',
    ];

    $dayNumber = (int) date('N');
    $dayKey    = $dayMap[$dayNumber] ?? 'seg';
    $nowTime   = date('H:i');

    $slots = $schedule[$dayKey]['slots'] ?? [];
    $current = null;
    $next    = null;

    $nextDayKey = $dayMap[($dayNumber % 7) + 1] ?? 'seg';

    foreach ($slots as $index => $slot) {
        $start = $slot['start'] ?? '00:00';
        $end   = $slot['end'] ?? '23:59';
        if ($nowTime >= $start && $nowTime < $end) {
            $current = $slot;
            $next    = $slots[$index + 1] ?? ($schedule[$nextDayKey]['slots'][0] ?? null);
            break;
        }
    }

    if ($current === null && !empty($slots)) {
        $current = $slots[0];
        $next    = $slots[1] ?? null;
    }

    return [
        'day_key'   => $dayKey,
        'day_label' => $schedule[$dayKey]['label'] ?? 'Hoje',
        'current'   => $current,
        'next'      => $next,
    ];
}
