<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$config = tva_site_config();
$liveSlot = tva_get_live_slot();
$current = $liveSlot['current'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Oficial — <?= e($config['site']['name']) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="player-embed-body">
    <div class="player-embed-screen">
        <div class="player-embed-screen__glow" aria-hidden="true"></div>
        <div class="player-embed-screen__content">
            <div class="player-embed-screen__top">
                <span class="status-pill">
                    <span class="live-dot" aria-hidden="true"></span>
                    TV ABERTA SÃO PAULO • SINAL AO VIVO
                </span>
                <span class="player-embed-screen__clock"><?= e(date('H:i')) ?> (BRT)</span>
            </div>

            <div class="player-embed-screen__center">
                <span class="player-embed-screen__logo-box">
                    <img src="imagens/logo.png" alt="<?= e($config['site']['name']) ?>" width="211" height="99" class="player-embed-screen__logo">
                </span>
                <h1 class="player-embed-screen__title">Player Oficial Pronto para Conexão</h1>
                <?php if ($current !== null): ?>
                    <p class="player-embed-screen__program">
                        Faixa atual prevista: <strong><?= e($current['title']) ?></strong>
                        (<?= e($current['start']) ?> – <?= e($current['end']) ?>)
                    </p>
                <?php endif; ?>
                <p class="player-embed-screen__note">
                    Para exibir sua transmissão real neste quadro, insira a URL do player em
                    <code>config/site.php</code> na chave <code>stream.live_iframe_url</code>.
                </p>
            </div>

            <div class="player-embed-screen__bars" aria-hidden="true">
                <span></span><span></span><span></span><span></span><span></span>
            </div>
        </div>
    </div>
</body>
</html>
