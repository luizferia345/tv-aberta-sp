<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

if (http_response_code() !== 404) {
    http_response_code(404);
}

$pageTitle = 'Página não encontrada';
$pageDescription = 'A página solicitada não foi localizada. Volte para o sinal ao vivo ou explore a programação.';
$activeNav = '';

require __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="error-box">
            <span class="badge badge--crimson">Erro 404</span>
            <h1 class="error-box__title">Conteúdo não encontrado</h1>
            <p class="error-box__text">
                O endereço solicitado pode ter sido alterado ou não existe. Você pode acompanhar o sinal ao vivo na página inicial ou navegar pelas seções abaixo.
            </p>
            <div class="inline-actions inline-actions--center">
                <a href="index.php" class="btn btn--primary">Ir para Início e TV Ao Vivo</a>
                <a href="programacao.php" class="btn btn--outline">Ver Programação</a>
                <a href="contato.php" class="btn btn--ghost">Fale Conosco</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
