<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

/**
 * Catálogo editável de programas da TV Aberta São Paulo.
 * Atualize títulos, apresentadores, horários e sinopses conforme a grade oficial.
 */
return [
    [
        'slug'        => 'jornal-da-capital',
        'title'       => 'Jornal da Capital',
        'category'    => 'Jornalismo',
        'schedule'    => 'Segunda a Sexta, às 08h00 e 19h00',
        'presenter'   => 'Equipe de Jornalismo Comunitário',
        'featured'    => true,
        'accent'      => 'Ao Vivo',
        'summary'     => 'As principais notícias dos bairros de São Paulo, serviços públicos, mobilidade urbana e pautas cidadãs.',
        'description' => [
            'O Jornal da Capital leva informação local com foco nos acontecimentos que impactam diretamente o cotidiano dos moradores de todas as regiões da cidade de São Paulo.',
            'Com participação de lideranças comunitárias, especialistas em políticas públicas e correspondentes regionais, o telejornal prioriza o serviço à população e o jornalismo plural.',
        ],
        'topics'      => ['Cidade e Mobilidade', 'Direitos do Cidadão', 'Serviços Públicos', 'Agenda nos Bairros'],
    ],
    [
        'slug'        => 'debate-paulistano',
        'title'       => 'Debate Paulistano',
        'category'    => 'Debates',
        'schedule'    => 'Terças e Quintas, às 21h00',
        'presenter'   => 'Mediação de Convidados & Bancada Plural',
        'featured'    => true,
        'accent'      => 'Inédito',
        'summary'     => 'Discussões aprofundadas sobre urbanismo, educação, saúde, habitação e os rumos da metrópole.',
        'description' => [
            'Programa semanal dedicado ao diálogo democrático entre representantes da sociedade civil, acadêmicos, gestores públicos e movimentos sociais.',
            'Sem cortes e com tempo justo de exposição, o Debate Paulistano abre espaço para diferentes visões sobre os desafios de São Paulo.',
        ],
        'topics'      => ['Políticas Públicas', 'Urbanismo e Moradia', 'Educação e Saúde', 'Participação Popular'],
    ],
    [
        'slug'        => 'cultura-em-cena',
        'title'       => 'Cultura em Cena SP',
        'category'    => 'Cultura',
        'schedule'    => 'Quartas e Sábados, às 20h00',
        'presenter'   => 'Produção Independente Cultural',
        'featured'    => true,
        'accent'      => 'Destaque',
        'summary'     => 'Teatro, música independente, saraus periféricos, cinema nacional e exposições gratuitas pela cidade.',
        'description' => [
            'Um roteiro completo pela produção cultural paulistana fora do circuito comercial tradicional, valorizando coletivos, artistas independentes e espaços culturais de bairro.',
            'Apresenta entrevistas exclusivas, pocket shows em estúdio e cobertura dos principais festivais independentes.',
        ],
        'topics'      => ['Música Independente', 'Teatro e Dança', 'Literatura e Saraus', 'Roteiro Gratuito'],
    ],
    [
        'slug'        => 'voz-da-comunidade',
        'title'       => 'Voz da Comunidade',
        'category'    => 'Comunidade',
        'schedule'    => 'Segunda a Sexta, às 14h00',
        'presenter'   => 'Produtores Associados',
        'featured'    => true,
        'accent'      => 'Interativo',
        'summary'     => 'Espaço aberto para associações, ONGs, projetos sociais e iniciativas solidárias da Grande São Paulo.',
        'description' => [
            'O Voz da Comunidade materializa a vocação da televisão comunitária: dar microfone e câmera a quem constrói transformações sociais reais nos bairros.',
            'A cada edição, coletivos e projetos apresentam suas ações, campanhas de voluntariado e resultados junto à comunidade.',
        ],
        'topics'      => ['Terceiro Setor', 'Ação Social', 'Economia Solidária', 'Juventude e Esporte'],
    ],
    [
        'slug'        => 'saude-e-bem-estar',
        'title'       => 'Saúde & Bem-Estar em Foco',
        'category'    => 'Variedades',
        'schedule'    => 'Segundas e Quartas, às 11h00',
        'presenter'   => 'Especialistas Convidados',
        'featured'    => false,
        'accent'      => 'Serviço',
        'summary'     => 'Prevenção, atendimento no SUS, nutrição acessível, saúde mental e qualidade de vida na rotina urbana.',
        'description' => [
            'Conversas claras com médicos, nutricionistas, psicólogos e educadores físicos para tirar dúvidas do público com linguagem acessível e embasamento científico.',
        ],
        'topics'      => ['Prevenção', 'Saúde Mental', 'Alimentação Saudável', 'Rede Pública'],
    ],
    [
        'slug'        => 'memoria-sp',
        'title'       => 'Memória & Patrimônio SP',
        'category'    => 'Cultura',
        'schedule'    => 'Domingos, às 18h00',
        'presenter'   => 'Núcleo Documental',
        'featured'    => false,
        'accent'      => 'Documental',
        'summary'     => 'Documentários e entrevistas sobre a história dos bairros, arquitetura e personagens marcantes de São Paulo.',
        'description' => [
            'Série documental dedicada a preservar a memória afetiva, histórica e arquitetônica dos territórios paulistanos por meio de depoimentos e acervo visual.',
        ],
        'topics'      => ['História Local', 'Patrimônio', 'Documentários', 'Acervo'],
    ],
    [
        'slug'        => 'esporte-varzea-acao',
        'title'       => 'Esporte & Várzea em Ação',
        'category'    => 'Esportes',
        'schedule'    => 'Sábados, às 16h00',
        'presenter'   => 'Equipe Esportiva Independente',
        'featured'    => false,
        'accent'      => 'Regional',
        'summary'     => 'Cobertura do futebol de várzea, campeonatos amadores, artes marciais e projetos esportivos juvenis.',
        'description' => [
            'Acompanhe a paixão pelo esporte nos campos de várzea e quadras comunitárias da capital, com entrevistas, placares e histórias de superação.',
        ],
        'topics'      => ['Futebol de Várzea', 'Esporte Base', 'Modalidades Olímpicas', 'Agenda Esportiva'],
    ],
    [
        'slug'        => 'empreende-sampa',
        'title'       => 'Empreende Sampa',
        'category'    => 'Variedades',
        'schedule'    => 'Sextas, às 17h00',
        'presenter'   => 'Consultores e Empreendedores Locais',
        'featured'    => false,
        'accent'      => 'Negócios',
        'summary'     => 'Dicas práticas para microempreendedores, comércio local, cooperativas e inovação social na capital.',
        'description' => [
            'Voltado a pequenos negócios e trabalhadores autônomos, o programa traz orientações sobre gestão, crédito consciente, marketing digital e formalização.',
        ],
        'topics'      => ['MEI e Pequenos Negócios', 'Comércio de Bairro', 'Inovação', 'Gestão Prática'],
    ],
];
