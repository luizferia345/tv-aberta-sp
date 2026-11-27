<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

$config = tva_site_config();
$pageTitle = 'Política de Privacidade e LGPD';
$pageDescription = 'Informações sobre privacidade, cookies estritamente necessários e proteção de dados pessoais no portal da TV Aberta São Paulo.';
$activeNav = '';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Caminho de navegação">
            <a href="index.php">Início</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Política de Privacidade</span>
        </nav>
        <span class="eyebrow">Transparência &amp; LGPD</span>
        <h1 class="page-hero__title">Política de Privacidade e Termos de Uso</h1>
        <p class="page-hero__lead">
            Entenda como tratamos as informações enviadas pelos visitantes e as medidas técnicas aplicadas para manter a segurança do portal.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="prose-block prose-block--narrow">
            <h2>1. Dados Coletados</h2>
            <p>
                A navegação pelas páginas públicas e o acesso ao player ao vivo na página inicial não exigem cadastro prévio. Dados pessoais (como nome, e-mail, telefone e mensagem) são coletados apenas quando você preenche voluntariamente o formulário em <a href="contato.php">Fale Conosco</a>.
            </p>

            <h2>2. Finalidade do Tratamento</h2>
            <p>
                As informações enviadas via formulário são utilizadas exclusivamente para responder dúvidas, analisar propostas de programas, encaminhar sugestões de pauta ou atender ocorrências técnicas relatadas pelo telespectador, em conformidade com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018).
            </p>

            <h2>3. Cookies e Sessão de Segurança</h2>
            <p>
                Utilizamos apenas cookie estritamente necessário de sessão (<code>TVASPSESSID</code>) com atributos <code>HttpOnly</code> e <code>SameSite=Lax</code> para proteger o formulário contra envios automatizados e ataques CSRF. Não utilizamos cookies invasivos de rastreamento publicitário.
            </p>

            <h2>4. Conteúdo Incorporado (Player Ao Vivo)</h2>
            <p>
                O reprodutor de vídeo na página inicial pode carregar a transmissão a partir do provedor oficial configurado pela emissora, restrito por política de segurança (<code>Content-Security-Policy</code>) apenas aos domínios autorizados em <code>config/site.php</code>.
            </p>

            <h2>5. Direitos do Titular</h2>
            <p>
                Você pode solicitar confirmação, atualização ou exclusão de seus registros de contato a qualquer momento pelo e-mail <a href="mailto:<?= e($config['contact']['email']) ?>"><?= e($config['contact']['email']) ?></a>.
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
