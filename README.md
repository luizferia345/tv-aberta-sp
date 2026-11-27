# 📺 Portal TV Aberta São Paulo

![PHP 8+](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![GitHub Pages](https://img.shields.io/badge/Portf%C3%B3lio-GitHub%20Pages-222222?style=for-the-badge&logo=github&logoColor=white)

Portal institucional moderno, responsivo e seguro desenvolvido para a **TV Aberta São Paulo** — canal comunitário, plural e independente da capital paulista.

---

## 🌐 Visualização Online (Portfólio Temporário)

> **Acesse a prévia navegável do site:**  
> 👉 **[https://luizferia345.github.io/tv-aberta-sp/](https://luizferia345.github.io/tv-aberta-sp/)**

> [!NOTE]
> Esta versão hospedada no **GitHub Pages** é um **portfólio temporário apenas para visualização**, gerado automaticamente via GitHub Actions (`php scripts/build-static.php`). Como o GitHub Pages serve apenas arquivos estáticos, o processamento backend em PHP (como o envio do formulário de contato e o cálculo de programação em tempo real) funciona integralmente ao rodar o projeto em um servidor PHP.

---

## ✨ Principais Funcionalidades

- **🎥 Player Ao Vivo em Destaque (`index.php`)**: Quadro `<iframe>` responsivo 16:9 no topo da página inicial, com **Modo Teatro**, botão de recarga do player e painel lateral em tempo real (**"No Ar Agora"** e **"A Seguir"**).
- **📅 Grade de Programação Interativa (`programacao.php`)**: Programação semanal completa (Segunda a Domingo) com abas dinâmicas, busca instantânea por título/categoria e destaque automático da atração no ar (horário de Brasília).
- **🎬 Catálogo de Programas (`programas.php` e `programa.php`)**: Listagem filtrável por categoria e busca em tempo real, com páginas dedicadas para cada programa (sinopse, apresentadores, horários e temas).
- **📰 Central de Notícias (`noticias.php` e `noticia.php`)**: Comunicados institucionais e novidades da emissora com filtro por categoria e leitura completa.
- **📡 Guia "Como Assistir" (`como-assistir.php`)**: Informações de sintonia por operadora (Claro tv+ / NET, Vivo TV / Fibra) e acesso via streaming web 24h.
- **✉️ Fale Conosco / Seja um Produtor (`contato.php`)**: Formulário completo de atendimento e submissão de propostas de programas, com mapa de localização integrado.
- **🔒 Privacidade & LGPD (`privacidade.php`)**: Página dedicada de transparência e proteção de dados.

---

## 🗺️ Mapa de Páginas

| Página | Descrição |
| :--- | :--- |
| `index.php` | Página inicial com player ao vivo, "No Ar Agora", destaques, canais e notícias |
| `sobre.php` | História institucional da TV Aberta SP, missão, pilares e perguntas frequentes |
| `programacao.php` | Grade semanal interativa (Seg–Dom) com busca e destaque do programa atual |
| `programas.php` | Catálogo completo de programas com filtros por categoria |
| `programa.php?slug=...` | Página individual de detalhes de cada programa |
| `noticias.php` | Listagem de notícias e comunicados com busca e categorias |
| `noticia.php?slug=...` | Leitura completa de notícia individual |
| `como-assistir.php` | Operadoras, números de canal e orientações de acesso |
| `contato.php` | Formulário seguro de contato / envio de proposta de programa |
| `privacidade.php` | Política de Privacidade e conformidade com a LGPD |
| `player-placeholder.php` | Tela interna de player pronta para conexão do sinal ao vivo |
| `404.php` | Página de erro amigável |

---

## 🛡️ Segurança Aplicada (Versão PHP)

- **Content Security Policy (CSP)** estrita sem `unsafe-inline` em scripts/estilos e `frame-src` restrito a domínios autorizados (allowlist).
- **Cabeçalhos HTTP de proteção**: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy` e HSTS automático em HTTPS.
- **Proteção de diretórios internos**: `.htaccess` bloqueia acesso direto a `config/`, `app/`, `data/`, `includes/` e `storage/`, aliado à guarda `TVA_APP_ACCESS` em todos os arquivos internos.
- **Formulário protegido (`contato.php`)**: Token CSRF com `hash_equals`, validação de origem, campo honeypot, verificação temporal assinada por HMAC, rate limiting por IP e sanitização UTF-8.
- **Prevenção contra XSS, LFI e Open Redirect**: Escape consistente via `e()`, roteamento por whitelist de slugs e validação estrita de URLs (`safe_url` e `safe_iframe_url`).

---

## 📁 Estrutura do Projeto

```text
tv-aberta-sp/
├── .github/workflows/
│   └── deploy-pages.yml      # Deploy automático da prévia estática no GitHub Pages
├── app/
│   ├── bootstrap.php         # Inicialização, timezone e carregamento central
│   ├── repository.php        # Leitura de programas, notícias e cálculo "No Ar Agora"
│   └── security.php          # CSP, cabeçalhos, CSRF, sanitização e rate limit
├── assets/
│   ├── css/styles.css        # Design system responsivo completo
│   ├── img/logo.svg          # Ícone / favicon vetorial
│   └── js/main.js            # Menu mobile, Modo Teatro, abas e filtros instantâneos
├── config/
│   └── site.php              # Configurações centrais (player, canais, contatos, redes)
├── data/
│   ├── news.php              # Base de notícias e comunicados
│   ├── programs.php          # Catálogo de programas
│   └── schedule.php          # Grade semanal completa
├── imagens/
│   └── logo.png              # Logotipo oficial da emissora
├── includes/
│   ├── header.php            # Cabeçalho, barra ao vivo e navegação principal
│   └── footer.php            # Rodapé institucional e redes sociais
├── scripts/
│   └── build-static.php      # Exportador de HTML estático para GitHub Pages
├── storage/                  # Armazenamento local protegido (rate limit e mensagens)
├── router.php                # Roteador para servidor embutido do PHP
└── *.php                     # Páginas públicas do portal
```

---

## 🚀 Como Executar Localmente

### Pré-requisitos
- **PHP 8.1+** instalado no sistema.

### 1. Rodar a versão completa (PHP)

```powershell
php -S 127.0.0.1:8080 router.php
```

Abra [http://127.0.0.1:8080](http://127.0.0.1:8080) no navegador.

### 2. Gerar a prévia estática (opcional)

```powershell
php scripts/build-static.php
```

Os arquivos HTML prontos para hospedagem estática serão gerados na pasta `dist/`.

---

## ⚙️ Configuração para Produção

Para conectar os dados oficiais antes de publicar em servidor PHP de produção, edite `config/site.php`:

1. **`stream.live_iframe_url`**: insira a URL oficial do `<iframe>` da transmissão ao vivo.
2. **`stream.allowed_iframe_hosts`**: confirme se o domínio do player está na allowlist.
3. **`channels`, `contact` e `social`**: revise números de operadoras, telefone, endereço e links sociais.
4. **`security.app_secret`**: defina uma chave aleatória forte e exclusiva.

---

<p align="center">
  Desenvolvido por <strong>Luiz Dias</strong> • Portal TV Aberta São Paulo
</p>
