<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

$config = tva_site_config();
$social = $config['social'] ?? [];
?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="brand brand--footer" title="<?= e($config['site']['name']) ?> — Página Inicial">
                        <span class="brand__logo-box brand__logo-box--footer">
                            <img src="imagens/logo.png" alt="<?= e($config['site']['name']) ?>" class="brand__logo" width="211" height="99">
                        </span>
                    </a>
                    <p class="footer-brand__desc">
                        <?= e($config['site']['tagline']) ?>
                    </p>
                    <div class="social-links" aria-label="Redes sociais">
                        <?php if (!empty($social['instagram'])): ?>
                            <a href="<?= e(safe_url($social['instagram'])) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">Instagram</a>
                        <?php endif; ?>
                        <?php if (!empty($social['youtube'])): ?>
                            <a href="<?= e(safe_url($social['youtube'])) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">YouTube</a>
                        <?php endif; ?>
                        <?php if (!empty($social['facebook'])): ?>
                            <a href="<?= e(safe_url($social['facebook'])) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">Facebook</a>
                        <?php endif; ?>
                        <?php if (!empty($social['x'])): ?>
                            <a href="<?= e(safe_url($social['x'])) ?>" target="_blank" rel="noopener noreferrer" class="social-pill">X</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="footer-col">
                    <h2 class="footer-col__title">Navegação</h2>
                    <ul class="footer-links">
                        <li><a href="index.php">Início &amp; TV Ao Vivo</a></li>
                        <li><a href="sobre.php">Sobre a TV Aberta</a></li>
                        <li><a href="programacao.php">Grade de Programação</a></li>
                        <li><a href="noticias.php">Notícias &amp; Comunicados</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h2 class="footer-col__title">Participação</h2>
                    <ul class="footer-links">
                        <li><a href="como-assistir.php">Como Assistir</a></li>
                        <li><a href="contato.php">Fale Conosco</a></li>
                        <li><a href="contato.php?assunto=produtor#formulario-contato">Exiba seu Programa</a></li>
                        <li><a href="privacidade.php">Privacidade &amp; LGPD</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h2 class="footer-col__title">Atendimento</h2>
                    <ul class="footer-contact">
                        <li><strong>E-mail:</strong> <a href="mailto:<?= e($config['contact']['email']) ?>"><?= e($config['contact']['email']) ?></a></li>
                        <li><strong>Telefone:</strong> <?= e($config['contact']['phone']) ?></li>
                        <li><strong>Horário:</strong> <?= e($config['contact']['hours']) ?></li>
                        <li><strong>Local:</strong> <a href="contato.php#localizacao"><?= e($config['contact']['address']) ?></a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= e($config['site']['name']) ?>. Todos os direitos reservados.</p>
                <p class="footer-bottom__links">
                    <a href="privacidade.php">Política de Privacidade</a>
                    <span aria-hidden="true">•</span>
                    <a href="contato.php">Ouvidoria &amp; Contato</a>
                </p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js" defer></script>
</body>
</html>
