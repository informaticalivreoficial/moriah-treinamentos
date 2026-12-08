# Histórico do projeto — Moriah Treinamentos

Registro cronológico das mudanças relevantes do sistema (infraestrutura, dependências,
upgrades de framework e decisões técnicas). Atualize este arquivo a cada mudança
relevante, principalmente durante upgrades.

## Visão geral

- **Aplicação:** site institucional + painel administrativo de academia/centro de treinamento.
- **Stack:** Laravel 13, PHP 8.3, MariaDB/MySQL, Blade, AdminLTE 3, Bootstrap/jQuery,
  Laravel Mix, Sanctum, Sail.
- **Ambiente local:** `http://laravel.test`, phpMyAdmin `:8080`, Mailpit `:8025`.
- **Estrutura:** mantida a estrutura clássica do Laravel 10 (`app/Http/Kernel.php`,
  `app/Exceptions/Handler.php`, providers em `config/app.php`), suportada pelo Laravel 11+.

## Linha do tempo

| Data | Marco |
| --- | --- |
| — | Laravel 8 → 9 (`bbd67d2`) |
| — | Laravel 9 → 10 (`60bd004`) |
| 2026-12-07 | Ambiente local ajustado para PHP 8.3, Sail com MariaDB, Mailpit e Memcached (`a4c12bf`) |
| 2026-12-07 | Criados o agente especializado do projeto e este histórico |
| 2026-12-07 | **Laravel 10 → 11 concluído** (framework 11.57.2) |
| 2026-12-07 | **Laravel 11 → 12 concluído** (framework 12.75.0) |
| 2026-12-07 | **Laravel 12 → 13 concluído** (framework 13.45.0) |
| 2026-12-07 | Painel de Controle com Google Analytics (GA4), gráficos e indicadores |
| 2026-12-07 | Correção das imagens no Cloudflare R2 e do envio de e-mail do atendimento |
| 2026-12-07 | README do projeto reescrito com visão geral, setup, configuração e troubleshooting |

## Upgrades de framework

### Laravel 10 → 11 (concluído em 2026-12-07)

- **Framework:** `laravel/framework` `^10.0` → `^11.0` (instalado 11.57.2).
- **PHP mínimo:** 8.2 (ambiente já em 8.3).
- **Pacotes atualizados (versões instaladas):**
  - `laravel/sanctum` `^3.2` → `^4.4` (4.4.0)
  - `nunomaduro/collision` `^7.0` → `^8.1` (8.5.0, compatível com PHPUnit 10)
  - `spatie/laravel-analytics` `^5.0` → `^5.6` (5.6.0)
  - `spatie/laravel-sitemap` `^6.2` → `^7.3.8` (7.4.0)
  - `jeroennoten/laravel-adminlte` `^3.7` → `^3.16` (3.16.0)
  - `maatwebsite/excel` `^3.1.64` → `^3.1.70` (3.1.70)
  - `lucascudo/laravel-pt-br-localization` `^1.1` → `^3.0` (3.0.4)
  - `laravel/sail` `^1.16` → `^1.70` (1.70.0)
  - `guzzlehttp/guzzle` `^7.2` → `^7.9` (7.17.4)
  - `spatie/laravel-ignition` `^2.0` → `^2.12` (2.12.1)
- **Substituições/remoções:**
  - `weidner/goutte` (suporta no máximo Laravel 10) removido: não havia uso no
    código além do provider/alias em `config/app.php`. O equivalente moderno seria
    `symfony/browser-kit` (`HttpBrowser`), mas não é necessário no momento.
  - `werneckbh/laravel-qr-code` mantido: é agnóstico de framework e usado na view
    `admin/configuracoes.blade.php`; será reavaliado se quebrar.
- **Ajustes de código:**
  - Sanctum 4: `config/sanctum.php` atualizado para os middlewares do framework.
  - Sanctum 4: migration `2026_12_07_000001_add_expires_at_to_personal_access_tokens_table.php`
    adiciona `expires_at` à tabela existente.
  - `config/app.php`: removido provider/alias do Goutte.
- **Observação:** o Composer 2.11 bloqueia versões do Laravel 11 por avisos de
  segurança (série EOL). O update desta etapa usou `--no-blocking` apenas no
  comando; nenhuma política foi adicionada ao `composer.json`. O destino final
  (Laravel 13.45+) está corrigido.
- **Verificação:** `sail composer update --with-all-dependencies --no-blocking`,
  `sail artisan migrate`, `sail test`, `sail artisan route:list`,
  `sail artisan view:cache`, `sail artisan optimize:clear` e `curl` na home
  (`HTTP 200`).

### Laravel 11 → 12 (concluído em 2026-12-07)

- **Framework:** `laravel/framework` `^11.0` → `^12.0` (instalado 12.75.0).
- **PHP mínimo:** 8.2 (ambiente em 8.3).
- **Pacotes atualizados (versões instaladas):**
  - `phpunit/phpunit` `^10.5` → `^11.0` (11.5.58)
  - `nunomaduro/collision` → `^8.9` (8.9.6)
  - `spatie/laravel-analytics` → `^5.7` (5.7.2)
  - `spatie/laravel-sitemap` → `^8.0` (8.0.0)
  - `laravel/sanctum` → `^4.4` (4.5.0)
  - `jeroennoten/laravel-adminlte` → `^3.16` (3.16.0, mantido por compatibilidade de views)
  - `maatwebsite/excel` → `^3.1.70` (3.1.70)
  - `laravel/sail` → `^1.71` (1.71.0)
- **Ajustes de código:**
  - Carbon 3: `diffInDays()` agora retorna float com sinal. Ajustados os três usos
    para `diffInDays($data, true)` com cast para `int`, preservando o comportamento
    anterior em `ConfigController` (alerta de sitemap/RSS) e `PedidoController`
    (`days_due_date` do boleto).
  - `Storage::disk('local')`: o disco `local` já estava declarado explicitamente em
    `config/filesystems.php` com `storage_path('app')`; nenhuma mudança necessária.
  - Validação `image`: Laravel 12 deixa de aceitar SVG por padrão. O projeto usa
    `image` para logos/favicon; o comportamento seguro foi mantido (SVG rejeitado).
    Se for necessário aceitar SVG, usar `image:allow_svg` nos campos específicos.
  - Não há uso de `HasUuids`, `mergeIfMissing` ou rotas com nomes duplicados que
    tenham sido afetadas pelas mudanças de baixo impacto do Laravel 12.
- **Verificação:** `sail composer update --with-all-dependencies` (sem avisos de
  segurança), `sail artisan migrate`, `sail test`, `sail artisan route:list`,
  `sail artisan view:cache`, `sail artisan optimize:clear` e `curl` na home
  (`HTTP 200`).

### Laravel 12 → 13 (concluído em 2026-12-07)

- **Framework:** `laravel/framework` `^12.0` → `^13.0` (instalado 13.45.0).
- **PHP mínimo:** 8.3 (ambiente em 8.3; pacotes que exigem 8.4 foram evitados).
- **Pacotes atualizados (versões instaladas):**
  - `laravel/tinker` `^2.11` → `^3.0` (3.2.0)
  - `phpunit/phpunit` `^11.0` → `^12.0` (12.5.47)
  - `spatie/laravel-analytics` → `^5.7` (5.7.2; 5.8 exige PHP 8.4)
  - `spatie/laravel-sitemap` → `^8.0` (8.0.0)
  - `spatie/laravel-ignition` → `^2.12` (2.12.1)
  - `laravel/sail` → `^1.71` (1.71.0)
  - `nunomaduro/collision` → `^8.9` (8.9.6, compatível com PHPUnit 12)
- **Substituições:**
  - `werneckbh/laravel-qr-code` removido (abandonado, sem retorno de string SVG)
    e substituído por `simplesoftwareio/simple-qrcode` `^4.2` (4.2.0). A view
    `admin/configuracoes.blade.php` foi ajustada para `QrCode::format('svg')`
    e para exibir o SVG inline. A chamada antiga (`->svg()`) não retornava string,
    portanto o `<img src="">` já era renderizado vazio.
- **Ajustes de código:**
  - CSRF: criado `App\Http\Middleware\PreventRequestForgery` e atualizado
    `app/Http/Kernel.php` e `config/sanctum.php`; removido o antigo
    `VerifyCsrfToken` (o alias segue depreciado no framework).
  - Cache: adicionada a opção `serializable_classes => false` em `config/cache.php`
    (o projeto não armazena objetos no cache).
  - Sessão: `config/session.php` mantém `serialization => 'php'` para preservar as
    sessões ativas; migrar para `json` invalidaria todos os logins.
  - Prefixos de cache/cookie: as configurações do projeto já definem os valores
    explicitamente, então os nomes antigos foram preservados.
  - Paginação: o projeto não referencia `pagination::default`/`simple-default`;
    nenhuma alteração necessária.
  - Rotas com domínio, helpers `array_first`/`array_last`, `Manager::extend` e
    boot de models: não utilizados no projeto.
- **Verificação:** `sail composer update --with-all-dependencies` (sem avisos de
  segurança), `sail artisan migrate`, `sail test`, `sail artisan route:list`,
  `sail artisan view:cache`, `sail artisan optimize:clear`, geração de QR Code via
  Tinker e `curl` na home/login (`HTTP 200`).

## Painel administrativo — Google Analytics

- **Integração:** `spatie/laravel-analytics` 5.7.2 (GA4 Data API), com credenciais da
  conta de serviço via `ANALYTICS_CREDENTIALS_BASE64` (JSON em base64) e a propriedade
  em `ANALYTICS_PROPERTY_ID`.
- **Carregamento:** `AdminController::home()` monta os dados com cache de 30 minutos.
  Falhas da API são capturadas e exibidas como aviso no card, sem derrubar o painel;
  o erro também é registrado em log.
- **Indicadores:** visitantes, visualizações, sessões e tempo médio dos últimos 30
  dias, com comparação percentual contra os 30 dias anteriores; usuários online nos
  últimos 20 minutos e taxa de engajamento.
- **Tempo real:** o `Period::toMinuteRange()` do pacote usa o minuto atual como
  "minutos atrás" e fazia a API rejeitar a consulta em vários horários. A classe
  `App\Support\RealtimePeriod` monta o intervalo corretamente; uma falha no tempo
  real não derruba o restante do painel. O tempo real fica fora do cache de 30
  minutos e o cache do pacote foi reduzido para 1 minuto.
- **Gráficos e tabelas:** linha de visitantes/visualizações por dia (dias sem
  movimento preenchidos com zero), dispositivos, canais de aquisição, navegadores,
  países e páginas mais visitadas.
- **Chart.js:** o AdminLTE passou a usar o arquivo local
  `public/vendor/chart.js/Chart.bundle.min.js` (2.9.4) em vez do CDN.
- **Configuração:** `.env.example` corrigido para `ANALYTICS_PROPERTY_ID` e
  `ANALYTICS_CREDENTIALS_BASE64`.

## Mídia no Cloudflare R2

- **Disco padrão:** `FILESYSTEM_DRIVER=r2`, com `R2_ROOT=moriahtreinamento` e
  `AWS_PASTA` vazio. O `root` já representa a pasta do site no bucket; manter o
  prefixo em `AWS_PASTA` duplicava o caminho.
- **Caminhos legados:** os registros antigos guardavam `moriah-treinamentos/...`,
  enquanto os arquivos estão em `moriahtreinamento/...`. A migration
  `2026_12_07_120000_normaliza_caminhos_de_midia_para_r2` remove o prefixo legado
  das colunas de mídia (`post_gb.path`, `slides.imagem`, `users.avatar` e imagens de
  `configuracoes`).
- **Novos uploads:** usam `config('filesystems.pasta')` (equivalente a `AWS_PASTA`,
  vazio por padrão), em vez de `env('AWS_PASTA')` direto, para funcionar com
  `config:cache`.
- **Imagem de compartilhamento:** `ConfigService::getMetaImg()` passou a usar o
  `Storage` (R2) em vez de `File::exists('../public/storage/...')` e do cropper
  local.
- **Sitemap:** gerado no disco padrão (`config('filesystems.default')`) em vez do
  disco `s3` fixo.

## Formulário de atendimento e e-mail

- **Tratamento de falha:** o envio do e-mail de atendimento agora é capturado; se o
  provedor recusar a mensagem, o formulário devolve JSON com `error` em vez de
  HTTP 500. A confirmação ao visitante é enviada em um segundo `try`, então uma
  falha nela não desfaz o envio à equipe.
- **Remetente:** os Mailables `Atendimento` e `AtendimentoRetorno` não forçam mais
  `From` para o e-mail do site; usam `MAIL_FROM_ADDRESS`, que precisa ser de um
  domínio verificado no provedor.
- **Mailtrap:** o domínio `moriahtreinamento.com.br` está verificado na conta
  (`dns_verified: true`) e o `.env` usa `MAIL_MAILER=mailtrap` com
  `MAIL_FROM_ADDRESS=fale@moriahtreinamento.com.br`. O token do Mailtrap precisa
  ser da conta em que o domínio está verificado; um token de outra conta faz o
  Mailtrap recusar o remetente com erro 550.
- **Alternativa local:** para testar sem enviar e-mails reais, use
  `MAIL_MAILER=smtp`, `MAIL_HOST=mailpit`, `MAIL_PORT=1025` e
  `MAIL_ENCRYPTION=null`; os e-mails ficam disponíveis em
  `http://localhost:8025`.
- **Correção de JS:** o seletor `4('.form_hide')` foi corrigido para
  `$('.form_hide')` após o envio com sucesso.

## Tabela de decisões de pacotes

| Pacote | Situação | Decisão |
| --- | --- | --- |
| `weidner/goutte` | Sem suporte a Laravel 11+ | Removido (sem uso real) |
| `werneckbh/laravel-qr-code` | Abandonado e API antiga não retorna SVG como string | Substituído por `simplesoftwareio/simple-qrcode` 4.2 |
| `jeroennoten/laravel-adminlte` | v3.16 aceita 8+; v4 exige Laravel 12+ e muda templates | Mantido v3.16 |
| `intervention/image` | v2.7 agnóstico e compatível com PHP 8.3 | Mantido v2.7 (v3 tem breaking change) |
| `maatwebsite/excel` | v3.1.70 aceita Laravel 13; v4 tem breaking change | Mantido v3.1.70 |
| `spatie/laravel-analytics` | 5.8 exige PHP 8.4; 5.7.2 aceita 8.3 e Laravel 13 | Usar 5.7.2 |
| `spatie/laravel-sitemap` | 8.0 aceita Laravel 11–13 e PHP 8.2+ | Usar 8.0+ |

## Como reproduzir o ambiente

```bash
./vendor/bin/sail up -d
./vendor/bin/sail composer install
./vendor/bin/sail artisan migrate
./vendor/bin/sail test
```

## Pendências e riscos conhecidos

- O `AppServiceProvider::boot()` consulta o banco em todo boot; comandos Artisan
  exigem o MariaDB de pé.
- O projeto usa estrutura antiga de Kernel/Handler; upgrades devem preservá-la.
- O painel de Analytics depende de a conta de serviço ter acesso à propriedade GA4;
  se a API falhar, o dashboard mostra um aviso e registra `warning` no log.
- `intervention/image` v2 é um pacote antigo; funciona hoje, mas pode exigir
  substituição em versões futuras de PHP.
- AdminLTE 3 é mantido para não quebrar as views; a migração para AdminLTE 4/v4 do
  pacote é uma tarefa separada.
- O envio real de e-mails depende de o token do Mailtrap ser da conta em que
  `moriahtreinamento.com.br` está verificado. Se o token for de outra conta, o
  Mailtrap recusa o remetente com erro 550.
- A migration de mídia assume `R2_ROOT=moriahtreinamento`; se o bucket de produção
  usar outro layout de pastas, ajuste a configuração antes de executá-la.
