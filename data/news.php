<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

/**
 * Notícias, comunicados e chamadas institucionais editáveis.
 */
return [
    [
        'slug'     => 'novo-portal-tv-aberta-sp',
        'title'    => 'Novo portal da TV Aberta São Paulo entra no ar com player ao vivo integrado',
        'category' => 'Institucional',
        'date'     => '2026-11-25',
        'author'   => 'Redação TV Aberta SP',
        'summary'  => 'Experiência renovada em dispositivos móveis e computadores garante acesso rápido à transmissão ao vivo, grade atualizada e canais de contato.',
        'body'     => [
            'A TV Aberta São Paulo apresenta seu novo portal oficial, desenhado para oferecer navegação ágil, responsiva e segura em celulares, tablets e computadores.',
            'Logo na página inicial, o público continua encontrando o player da transmissão ao vivo sempre disponível, acompanhado do indicador do programa em exibição e da atração seguinte.',
            'Todas as seções — A TV, Programação, Catálogo de Programas, Como Assistir e Fale Conosco — foram reestruturadas para funcionar de forma completa e acessível.',
        ],
    ],
    [
        'slug'     => 'chamada-produtores-independentes',
        'title'    => 'Chamada aberta para novos produtores e projetos comunitários na grade',
        'category' => 'Produção',
        'date'     => '2026-11-18',
        'author'   => 'Coordenação de Grade',
        'summary'  => 'Associações, coletivos culturais, jornalistas independentes e entidades podem enviar propostas de programas diretamente pelo formulário oficial.',
        'body'     => [
            'Comprometida com a pluralidade de vozes na capital paulista, a TV Aberta São Paulo mantém fluxo contínuo para recebimento de propostas de novos programas e parcerias comunitárias.',
            'Podem participar produtoras independentes, coletivos de cultura, associações de bairro, universidades, sindicatos e iniciativas sem fins lucrativos alinhadas ao interesse público.',
            'Acesse a página Fale Conosco / Seja um Produtor para enviar a sinopse da sua atração, periodicidade sugerida e dados de contato da equipe.',
        ],
    ],
    [
        'slug'     => 'como-sintonizar-nas-operadoras',
        'title'    => 'Guia atualizado: como assistir à TV Aberta São Paulo na TV e pela internet',
        'category' => 'Serviço',
        'date'     => '2026-11-10',
        'author'   => 'Atendimento ao Telespectador',
        'summary'  => 'Confira os caminhos para acompanhar nossa programação pelas operadoras por assinatura na capital e pelo streaming gratuito na web.',
        'body'     => [
            'Quem acompanha a TV Aberta São Paulo pode sintonizar o canal nas operadoras parceiras na região metropolitana ou assistir diretamente pela internet sem necessidade de cadastro.',
            'Na página Como Assistir, reunimos as orientações passo a passo para localizar o canal na grade da sua operadora, ativar legendas quando disponíveis e otimizar a reprodução em Smart TVs e smartphones.',
        ],
    ],
    [
        'slug'     => 'cobertura-cultura-bairros-sp',
        'title'    => 'Cobertura especial destaca iniciativas culturais das cinco regiões da capital',
        'category' => 'Cultura',
        'date'     => '2026-11-02',
        'author'   => 'Núcleo Cultural',
        'summary'  => 'Série de reportagens e edições temáticas dá visibilidade a saraus, cineclubes e casas de cultura mantidas por coletivos paulistanos.',
        'body'     => [
            'Ao longo do mês, a faixa cultural da emissora dedica espaço ampliado a iniciativas realizadas nas zonas Norte, Sul, Leste, Oeste e Centro de São Paulo.',
            'As pautas incluem entrevistas com realizadores locais, agenda gratuita de fim de semana e registros em vídeo disponíveis na programação regular.',
        ],
    ],
];
