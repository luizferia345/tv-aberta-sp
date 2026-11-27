<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$config = tva_site_config();
$mapData = tva_google_maps_urls($config);
$pageTitle = 'Fale Conosco';
$pageDescription = 'Entre em contato com a TV Aberta São Paulo, envie sugestões de pauta ou proponha seu programa.';
$activeNav = 'contato';

$subjectOptions = [
    'geral'     => 'Atendimento Geral / Dúvidas',
    'produtor'  => 'Quero Exibir / Produzir um Programa',
    'pauta'     => 'Sugestão de Pauta / Notícia',
    'suporte'   => 'Suporte Técnico / Sinal da TV',
    'parcerias' => 'Apoio Cultural e Parcerias',
];

$requestedSubject = strtolower(trim((string) ($_GET['assunto'] ?? 'geral')));
$defaultSubject = array_key_exists($requestedSubject, $subjectOptions) ? $requestedSubject : 'geral';

$formData = [
    'name'         => '',
    'email'        => '',
    'phone'        => '',
    'organization' => '',
    'subject'      => $defaultSubject,
    'message'      => '',
    'lgpd'         => false,
];

$errors = [];
$flashSuccess = null;

if (isset($_SESSION['_contact_flash_success'])) {
    $flashSuccess = (string) $_SESSION['_contact_flash_success'];
    unset($_SESSION['_contact_flash_success']);
}

$secret = (string) ($config['security']['app_secret'] ?? 'tva-secret');
$minSeconds = (int) ($config['security']['min_form_seconds'] ?? 3);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Verificar CSRF
    if (!tva_verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sessão expirada ou token de segurança inválido. Recarregue a página e tente novamente.';
    }

    // 2. Verificar Origin quando enviado pelo navegador
    if (!empty($_SERVER['HTTP_ORIGIN']) && !empty($_SERVER['HTTP_HOST'])) {
        $originHost = strtolower((string) parse_url((string) $_SERVER['HTTP_ORIGIN'], PHP_URL_HOST));
        $serverHost = strtolower((string) preg_replace('/:\d+$/', '', (string) $_SERVER['HTTP_HOST']));
        if ($originHost !== '' && $serverHost !== '' && $originHost !== $serverHost) {
            $errors[] = 'Origem da requisição não autorizada.';
        }
    }

    // 3. Honeypot anti-bot
    $honeypot = trim((string) ($_POST['website_url'] ?? ''));
    if ($honeypot !== '') {
        $errors[] = 'Não foi possível validar o envio.';
    }

    // 4. Verificação assinada do tempo mínimo humano
    $renderedAt = (string) ($_POST['form_ts'] ?? '');
    $renderSig  = (string) ($_POST['form_sig'] ?? '');
    $expectedSig = hash_hmac('sha256', $renderedAt . '|' . session_id(), $secret);
    $elapsed = time() - (int) $renderedAt;

    if (!ctype_digit($renderedAt) || !hash_equals($expectedSig, $renderSig)) {
        $errors[] = 'Falha na validação temporal do formulário. Tente reenviar.';
    } elseif ($elapsed < $minSeconds || $elapsed > 86400) {
        $errors[] = 'Aguarde alguns segundos antes de enviar ou recarregue o formulário.';
    }

    // 5. Rate limit por IP
    if (empty($errors)) {
        $allowed = tva_check_rate_limit(
            'contact_form',
            (int) ($config['security']['rate_limit_max'] ?? 5),
            (int) ($config['security']['rate_limit_window'] ?? 900),
            $secret
        );
        if (!$allowed) {
            $errors[] = 'Muitas solicitações em pouco tempo. Por favor, aguarde alguns minutos antes de tentar novamente.';
        }
    }

    // 6. Sanitização e validação estrita de campos
    $formData['name']         = tva_clean_text($_POST['name'] ?? '');
    $formData['email']        = tva_clean_text($_POST['email'] ?? '');
    $formData['phone']        = tva_clean_text($_POST['phone'] ?? '');
    $formData['organization'] = tva_clean_text($_POST['organization'] ?? '');
    $formData['subject']      = strtolower(tva_clean_text($_POST['subject'] ?? 'geral'));
    $formData['message']      = tva_clean_text($_POST['message'] ?? '', true);
    $formData['lgpd']         = isset($_POST['lgpd']) && $_POST['lgpd'] === '1';

    if (tva_strlen($formData['name']) < 2 || tva_strlen($formData['name']) > 120) {
        $errors[] = 'Informe um nome válido (entre 2 e 120 caracteres).';
    }

    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL) || tva_strlen($formData['email']) > 160) {
        $errors[] = 'Informe um endereço de e-mail válido.';
    }

    if ($formData['phone'] !== '' && (!preg_match('/^[0-9()\s+\-]{7,24}$/', $formData['phone']))) {
        $errors[] = 'O telefone informado contém caracteres inválidos.';
    }

    if (tva_strlen($formData['organization']) > 120) {
        $errors[] = 'O nome da entidade/produtora não pode exceder 120 caracteres.';
    }

    if (!array_key_exists($formData['subject'], $subjectOptions)) {
        $errors[] = 'Selecione um assunto válido.';
        $formData['subject'] = 'geral';
    }

    if (tva_strlen($formData['message']) < 15 || tva_strlen($formData['message']) > 3000) {
        $errors[] = 'A mensagem deve conter entre 15 e 3.000 caracteres.';
    }

    if (!$formData['lgpd']) {
        $errors[] = 'É necessário concordar com o tratamento dos dados conforme a Política de Privacidade.';
    }

    if (empty($errors)) {
        $record = [
            'id'           => bin2hex(random_bytes(8)),
            'created_at'   => date('c'),
            'ip_hash'      => hash_hmac('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), $secret),
            'subject_key'  => $formData['subject'],
            'subject'      => $subjectOptions[$formData['subject']],
            'name'         => tva_neutralize_formula($formData['name']),
            'email'        => tva_neutralize_formula($formData['email']),
            'phone'        => tva_neutralize_formula($formData['phone']),
            'organization' => tva_neutralize_formula($formData['organization']),
            'message'      => tva_neutralize_formula($formData['message']),
        ];

        if (tva_store_submission($record)) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['_contact_flash_success'] = 'Sua mensagem foi registrada com sucesso! Nossa equipe responderá pelo e-mail informado.';
            header('Location: contato.php?enviado=1#formulario-contato', true, 303);
            exit;
        }

        $errors[] = 'Ocorreu uma falha interna ao registrar sua mensagem. Tente novamente ou envie e-mail diretamente.';
    }
}

$formTs  = (string) time();
$formSig = hash_hmac('sha256', $formTs . '|' . session_id(), $secret);
$csrfToken = tva_csrf_token();

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Fale Conosco</span>
        </nav>
        <span class="eyebrow">Atendimento &amp; Produção</span>
        <h1 class="page-hero__title">Fale com a TV Aberta São Paulo</h1>
        <p class="page-hero__lead">
            Envie sugestões de pauta, tire dúvidas sobre a programação, reporte problemas no sinal ou apresente seu projeto de programa.
        </p>
    </div>
</section>

<section class="section" id="formulario-contato">
    <div class="container">
        <div class="two-col-layout">
            <div class="form-card">
                <h2 class="form-card__title">Enviar Mensagem</h2>

                <?php if ($flashSuccess !== null): ?>
                    <div class="alert alert--success" role="status">
                        <?= e($flashSuccess) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert--error" role="alert">
                        <strong>Revise os pontos abaixo:</strong>
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="contato.php#formulario-contato" class="contact-form" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="form_ts" value="<?= e($formTs) ?>">
                    <input type="hidden" name="form_sig" value="<?= e($formSig) ?>">

                    <!-- Campo honeypot oculto apenas visualmente para bloquear bots -->
                    <div class="hp-field" aria-hidden="true">
                        <label for="website_url">Não preencha este campo</label>
                        <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid">
                        <div class="form-field">
                            <label for="name">Nome completo <span class="req">*</span></label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="input-control"
                                value="<?= e($formData['name']) ?>"
                                required
                                minlength="2"
                                maxlength="120"
                                autocomplete="name"
                            >
                        </div>

                        <div class="form-field">
                            <label for="email">E-mail <span class="req">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="input-control"
                                value="<?= e($formData['email']) ?>"
                                required
                                maxlength="160"
                                autocomplete="email"
                            >
                        </div>

                        <div class="form-field">
                            <label for="phone">Telefone / WhatsApp</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="input-control"
                                value="<?= e($formData['phone']) ?>"
                                maxlength="24"
                                placeholder="(11) 99999-9999"
                                autocomplete="tel"
                            >
                        </div>

                        <div class="form-field">
                            <label for="organization">Coletivo / Entidade / Produtora</label>
                            <input
                                type="text"
                                id="organization"
                                name="organization"
                                class="input-control"
                                value="<?= e($formData['organization']) ?>"
                                maxlength="120"
                                placeholder="Opcional"
                            >
                        </div>
                    </div>

                    <div class="form-field">
                        <label for="subject">Assunto <span class="req">*</span></label>
                        <select id="subject" name="subject" class="input-control" required>
                            <?php foreach ($subjectOptions as $key => $label): ?>
                                <option value="<?= e($key) ?>"<?= $formData['subject'] === $key ? ' selected' : '' ?>>
                                    <?= e($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="message">Mensagem <span class="req">*</span></label>
                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            class="input-control"
                            required
                            minlength="15"
                            maxlength="3000"
                            placeholder="Descreva sua solicitação, sugestão de pauta ou proposta de programa..."
                        ><?= e($formData['message']) ?></textarea>
                        <small class="field-hint">Mínimo de 15 caracteres. Máximo de 3.000 caracteres.</small>
                    </div>

                    <div class="form-check">
                        <input
                            type="checkbox"
                            id="lgpd"
                            name="lgpd"
                            value="1"
                            <?= $formData['lgpd'] ? 'checked' : '' ?>
                            required
                        >
                        <label for="lgpd">
                            Concordo com o uso dos dados informados exclusivamente para retorno do meu contato, conforme a
                            <a href="privacidade.php">Política de Privacidade</a>.
                        </label>
                    </div>

                    <button type="submit" class="btn btn--primary">
                        Enviar Mensagem com Segurança
                    </button>
                </form>
            </div>

            <aside class="info-panel">
                <h2 class="info-panel__title">Canais Oficiais</h2>
                <dl class="spec-list">
                    <div>
                        <dt>E-mail Institucional</dt>
                        <dd><a href="mailto:<?= e($config['contact']['email']) ?>"><?= e($config['contact']['email']) ?></a></dd>
                    </div>
                    <div>
                        <dt>Produção &amp; Grade</dt>
                        <dd><a href="mailto:<?= e($config['contact']['press_email']) ?>"><?= e($config['contact']['press_email']) ?></a></dd>
                    </div>
                    <div>
                        <dt>Telefone</dt>
                        <dd><?= e($config['contact']['phone']) ?></dd>
                    </div>
                    <div>
                        <dt>Horário de Atendimento</dt>
                        <dd><?= e($config['contact']['hours']) ?></dd>
                    </div>
                    <div>
                        <dt>Endereço</dt>
                        <dd>
                            <?= e($config['contact']['address']) ?>
                            <div class="spec-list__action">
                                <a href="#localizacao" class="link-arrow">Ver no mapa</a>
                            </div>
                        </dd>
                    </div>
                </dl>

                <div class="security-note">
                    <h3>Proteção de Dados</h3>
                    <p>
                        Este formulário conta com validação de sessão (CSRF), verificação anti-spam, limitação automática de tentativas e armazenamento protegido fora de acesso público.
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section section--tinted" id="localizacao" aria-labelledby="titulo-localizacao">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">Onde Estamos</span>
                <h2 id="titulo-localizacao" class="section-title">Localização da Emissora</h2>
                <p class="section-subtitle">
                    <?= e($config['contact']['address']) ?> • <?= e($config['site']['city']) ?>
                </p>
            </div>
            <a
                href="<?= e($mapData['external_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn--outline btn--sm"
            >
                Abrir no Google Maps
            </a>
        </div>

        <div class="map-card">
            <div class="map-frame">
                <iframe
                    src="<?= e($mapData['embed_url']) ?>"
                    title="Mapa de localização — <?= e($mapData['query']) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
