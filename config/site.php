<?php
declare(strict_types=1);

if (!defined('TVA_APP_ACCESS')) {
    http_response_code(403);
    exit('Acesso negado.');
}

/**
 * Configuração central da TV Aberta São Paulo.
 *
 * IMPORTANTE: Atualize os campos marcados com "Atualize aqui" com os dados oficiais
 * (URL do iframe ao vivo, números de canal, endereço, telefone, e-mail e redes sociais).
 */
return [
    'site' => [
        'name'        => 'TV Aberta São Paulo',
        'short_name'  => 'TV Aberta SP',
        'tagline'     => 'Comunicação comunitária, plural e independente na capital paulista.',
        'description' => 'Assista ao vivo à TV Aberta São Paulo, confira a programação completa, conheça os programas e entre em contato com a emissora.',
        'city'        => 'São Paulo - SP',
        'canonical_url' => 'https://tvaberta.tv.br',
        // Altere para false apenas em ambiente de desenvolvimento se precisar diagnosticar erros
        'production'  => true,
    ],

    'stream' => [
        // Atualize aqui com a URL exata do <iframe> da transmissão ao vivo do site atual
        // Exemplo: 'https://www.youtube.com/embed/SEU_VIDEO_ID?autoplay=1&mute=1'
        // Ou URL do player HLS/RTMP/CDN usado pela emissora.
        // Enquanto permanecer 'player-placeholder.php', o player interno exibirá o painel pronto para conexão.
        'live_iframe_url'   => 'player-placeholder.php',
        'iframe_title'      => 'Transmissão ao vivo da TV Aberta São Paulo',
        'status_label'      => 'AO VIVO',
        'fallback_message'  => 'Transmissão em carregamento. Caso o vídeo não inicie automaticamente, verifique o bloqueador de anúncios ou recarregue a página.',

        // Lista branca (allowlist) de domínios permitidos para o <iframe> (protege contra injeção de frames maliciosos e configura a CSP)
        'allowed_iframe_hosts' => [
            'tvaberta.tv.br',
            'www.tvaberta.tv.br',
            'player.tvaberta.tv.br',
            'www.youtube.com',
            'youtube.com',
            'www.youtube-nocookie.com',
            'player.vimeo.com',
            'player.twitch.tv',
            'www.dailymotion.com',
            'cdn.jmvstream.com',
            'player.jmvstream.com',
            'stmv1.srvif.com',
            'embed.logicahost.com.br',
        ],
    ],

    // Atualize aqui com os canais/operadoras oficiais exibidos no site atual
    'channels' => [
        [
            'operator'    => 'Claro tv+ / NET',
            'channel'     => 'Canal 9 (Digital) / 509 (HD)', // Confirme o número oficial no site atual
            'region'      => 'São Paulo Capital',
            'description' => 'Sintonize diretamente pelo decodificador da operadora na grade comunitária da capital.',
        ],
        [
            'operator'    => 'Vivo TV / Fibra',
            'channel'     => 'Canal 186 / Cabo 9', // Confirme o número oficial no site atual
            'region'      => 'Grande São Paulo',
            'description' => 'Disponível no guia de canais públicos e comunitários.',
        ],
        [
            'operator'    => 'Streaming Web 24h',
            'channel'     => 'Player Oficial Online',
            'region'      => 'Todo o Brasil',
            'description' => 'Assista gratuitamente em tempo real pelo computador, celular ou tablet na página inicial.',
        ],
    ],

    // Atualize aqui com os dados institucionais e de contato reais
    'contact' => [
        'email'       => 'contato@tvaberta.tv.br',
        'press_email' => 'producao@tvaberta.tv.br',
        'phone'       => '(11) 3868-2802', // Atualize com o telefone oficial
        'whatsapp'    => '(11) 99999-9999', // Ex: 'https://wa.me/5511999999999'
        'address'     => 'Alameda Santos, 2223 - 8° andar - Jardins',
        'hours'       => 'Segunda a Sexta, das 09h às 18h',
        // URL opcional para sobrescrever o iframe do Google Maps; vazia = usa automaticamente o endereço acima
        'map_embed_url'     => '',
        'allowed_map_hosts' => [
            'www.google.com',
            'maps.google.com',
        ],
    ],

    // Atualize aqui com os links oficiais das redes sociais
    'social' => [
        'instagram' => 'https://www.instagram.com/tvabertasaopaulo_1',
        'youtube'   => 'https://www.youtube.com/@TVabertaSP/',
        'facebook'  => 'https://www.facebook.com/TVabertaSP/',
        'x'         => 'https://x.com/',
    ],

    'security' => [
        // Chave secreta usada para hashing de rate limit (altere para uma string aleatória única em produção)
        'app_secret'         => 'tva-sp-change-this-secret-in-production-2026',
        'rate_limit_max'     => 5,    // Máximo de envios do formulário
        'rate_limit_window'  => 900,  // Janela em segundos (15 minutos)
        'min_form_seconds'   => 3,    // Tempo mínimo humano para preenchimento do formulário
    ],
];
