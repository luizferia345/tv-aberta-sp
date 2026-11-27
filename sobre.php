<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$config = tva_site_config();
$pageTitle = 'A TV — Institucional';
$pageDescription = 'Conheça a história, a missão comunitária e os princípios editoriais da TV Aberta São Paulo.';
$activeNav = 'sobre';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">A TV</span>
        </nav>
        <span class="eyebrow">Institucional</span>
        <h1 class="page-hero__title">Comunicação Comunitária, Plural e Independente</h1>
        <p class="page-hero__lead">
            A <?= e($config['site']['name']) ?> é um canal dedicado à expressão cidadã, cultura local, jornalismo comunitário e participação democrática na capital paulista.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="two-col-layout">
            <div class="prose-block">
                <h2>Nossa Missão</h2>
                <p>
                    A televisão comunitária existe para ampliar o direito humano à comunicação. Na TV Aberta São Paulo, associações, produtores independentes, coletivos de cultura, educadores e movimentos sociais encontram espaço para produzir conteúdo relevante para a vida nos bairros.
                </p>
                <p>
                    Diferente da grade puramente comercial, nossa programação valoriza a diversidade regional de São Paulo, promovendo debates públicos, serviço ao cidadão, cobertura esportiva de várzea, memória histórica e manifestações culturais independentes.
                </p>

                <h2>Compromissos Editoriais</h2>
                <ul class="check-list">
                    <li>Acesso democrático e pluralidade de vozes da sociedade civil paulistana.</li>
                    <li>Independência editorial com foco no interesse público e nos direitos humanos.</li>
                    <li>Fomento à produção audiovisual independente e à formação comunitária.</li>
                    <li>Transmissão aberta pela internet e distribuição em operadoras na capital.</li>
                </ul>
            </div>

            <aside class="info-panel">
                <h2 class="info-panel__title">Pilares da Emissora</h2>
                <div class="pillar-list">
                    <div class="pillar-item">
                        <span class="pillar-item__num">01</span>
                        <div>
                            <h3>Cidadania Ativa</h3>
                            <p>Espaço permanente para pautas de saúde, educação, mobilidade, moradia e direitos sociais.</p>
                        </div>
                    </div>
                    <div class="pillar-item">
                        <span class="pillar-item__num">02</span>
                        <div>
                            <h3>Cultura Paulistana</h3>
                            <p>Divulgação contínua de artistas independentes, saraus, teatro, cinema e patrimônio local.</p>
                        </div>
                    </div>
                    <div class="pillar-item">
                        <span class="pillar-item__num">03</span>
                        <div>
                            <h3>Transparência &amp; Acesso</h3>
                            <p>Canais abertos para envio de propostas de programas, sugestões de pauta e ouvidoria.</p>
                        </div>
                    </div>
                </div>
                <div class="info-panel__cta">
                    <a href="contato.php?assunto=produtor#formulario-contato" class="btn btn--primary btn--full">
                        Quero Produzir um Programa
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
                <span class="section-eyebrow">Perguntas Frequentes</span>
                <h2 class="section-title">Dúvidas sobre a TV Aberta São Paulo</h2>
            </div>
        </div>

        <div class="faq-list">
            <details class="faq-item" open>
                <summary class="faq-item__q">Como posso assistir à TV Aberta São Paulo ao vivo?</summary>
                <div class="faq-item__a">
                    <p>
                        O sinal ao vivo está sempre disponível diretamente na <a href="index.php#ao-vivo">página inicial do site</a> e também nas operadoras listadas na página <a href="como-assistir.php">Como Assistir</a>.
                    </p>
                </div>
            </details>
            <details class="faq-item">
                <summary class="faq-item__q">Quem pode enviar uma proposta de programa para a emissora?</summary>
                <div class="faq-item__a">
                    <p>
                        Associações comunitárias, produtoras independentes, coletivos culturais, instituições de ensino e comunicadores podem enviar sinopse e formato pelo formulário em <a href="contato.php?assunto=produtor#formulario-contato">Seja um Produtor</a>.
                    </p>
                </div>
            </details>
            <details class="faq-item">
                <summary class="faq-item__q">Como enviar sugestões de pauta ou comunicados comunitários?</summary>
                <div class="faq-item__a">
                    <p>
                        Utilize a página <a href="contato.php">Fale Conosco</a> selecionando o assunto "Sugestão de Pauta" ou escreva diretamente para <a href="mailto:<?= e($config['contact']['email']) ?>"><?= e($config['contact']['email']) ?></a>.
                    </p>
                </div>
            </details>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
