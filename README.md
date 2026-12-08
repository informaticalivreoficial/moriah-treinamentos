# Moriah Treinamentos

Sistema web da **Moriah Treinamentos**: site institucional e painel administrativo
para gestão de conteúdo, planos, pedidos, alunos e comunicação com o público.

> Laravel 13 · PHP 8.3 · MariaDB · Blade + AdminLTE 3 · Laravel Sail · Cloudflare R2

---

## Sumário

- [Visão geral](#visão-geral)
- [Funcionalidades](#funcionalidades)
- [Stack](#stack)
- [Requisitos](#requisitos)
- [Começando](#começando)
- [Configuração](#configuração)
  - [Banco de dados](#banco-de-dados)
  - [Armazenamento de mídia (Cloudflare R2)](#armazenamento-de-mídia-cloudflare-r2)
  - [E-mail](#e-mail)
  - [Google Analytics](#google-analytics)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Rotas principais](#rotas-principais)
- [Comandos úteis](#comandos-úteis)
- [Testes](#testes)
- [Solução de problemas](#solução-de-problemas)
- [Documentação do projeto](#documentação-do-projeto)

---

## Visão geral

O projeto nasceu como um site institucional de academia/centro de treinamento e
cresceu para um pequeno CMS sob medida:

- **Site público** com home, blog, páginas institucionais, galerias,
  formulários de contato/atendimento, pesquisa, enquetes e newsletter.
- **Painel administrativo** (AdminLTE 3) com dashboard, editor de conteúdo,
  mídia, planos, pedidos, faturas e configurações globais do site.
- **Integrações** com Cloudflare R2 (mídia), Mailtrap/Mailpit (e-mail) e
  Google Analytics 4 (métricas).

```
┌──────────────────────────────┐        ┌──────────────────────────────┐
│         Site público         │        │      Painel /admin           │
│  home · blog · galerias      │        │  conteúdo · pedidos · config │
│  páginas · atendimento       │        │  mídia · newsletter · GA4    │
└──────────────┬───────────────┘        └──────────────┬───────────────┘
               │                                       │
               └───────────────┬───────────────────────┘
                               ▼
                    ┌─────────────────────┐
                    │      Laravel 13     │
                    │  Controllers/Models │
                    │  Services/Support   │
                    └──────┬───────┬──────┘
                           │       │
             ┌─────────────▼─┐   ┌─▼──────────────┐
             │   MariaDB     │   │ Cloudflare R2  │
             │  dados do     │   │ imagens/arquivos│
             │  site e admin │   │ (S3-compatible)│
             └───────────────┘   └────────────────┘
```

---

## Funcionalidades

### Site

| Área | Descrição |
| --- | --- |
| Home | Banner/slides, destaques, chamadas e blocos configuráveis pelo painel |
| Blog | Artigos com categorias, busca e paginação |
| Páginas | Conteúdo institucional cadastrado como “páginas” |
| Galerias | Álbuns de fotos com capa e imagens |
| Atendimento | Formulário que envia e-mail para a equipe e confirmação ao visitante |
| Newsletter | Inscrição em listas de e-mail |
| Pesquisa | Busca unificada no conteúdo do site |
| Enquetes | Enquetes masculina e feminina |
| SEO | Meta tags, imagem de compartilhamento, `sitemap` e `robots.txt` |

### Painel administrativo (`/admin`)

- **Dashboard** com indicadores (usuários, clientes, newsletter, posts) e gráficos.
- **Analytics** com dados do Google Analytics 4 e usuários online em tempo real.
- **Configurações** globais: nome do site, logos, favicon, meta imagem, redes
  sociais, dados de contato e SMTP.
- **Menu do site** editável.
- **Planos** e **pedidos** (com telas de faturas).
- **Usuários** (administradores, editores e clientes/alunos), com avatar.
- **Posts**: artigos, páginas e categorias.
- **Banner slides**, **galerias** e **parceiros**.
- **E-mail**: envio avulso e gestão de listas/newsletters.
- **Sitemap** gerado pelo painel.

---

## Stack

| Camada | Tecnologia |
| --- | --- |
| Framework | Laravel 13 (estrutura clássica de Kernel/Handler preservada) |
| Linguagem | PHP 8.3 |
| Banco | MariaDB 10 / MySQL |
| Views | Blade + AdminLTE 3 + Bootstrap + jQuery |
| Assets | Laravel Mix (Webpack) |
| Autenticação | Laravel UI + Sanctum |
| Mídia | Cloudflare R2 via `league/flysystem-aws-s3-v3` |
| E-mail | Mailtrap (produção) / Mailpit (local) |
| Métricas | `spatie/laravel-analytics` (GA4) |
| Planilhas | `maatwebsite/excel` |
| QR Code | `simplesoftwareio/simple-qrcode` |
| Imagens | `intervention/image` + `coffeecode/cropper` |
| Sitemap | `spatie/laravel-sitemap` |
| Ambiente | Laravel Sail (Docker) |

---

## Requisitos

- Docker e Docker Compose
- PHP 8.3 **dentro do container** (o host não precisa ter `pdo_mysql`)
- Node.js 18+ e npm (para compilar os assets)
- Conta no Cloudflare R2 (ou outro storage S3-compatible)
- Conta no Mailtrap (para envio real de e-mails)

> ⚠️ **Use sempre o Sail.** O `AppServiceProvider::boot()` consulta o banco durante
> o boot e o host não tem `pdo_mysql`; rodar `php artisan` direto no host falha.

---

## Começando

```bash
# 1. Clone o repositório
git clone <url-do-repositorio> Moriah-Treinamentos
cd Moriah-Treinamentos

# 2. Crie o .env a partir do exemplo
cp .env.example .env

# 3. Instale as dependências PHP (o Sail ainda não existe neste ponto)
composer install
# Sem Composer no host, use:
# docker run --rm -v "$PWD":/app -w /app composer:2 install

# 4. Suba os containers
./vendor/bin/sail up -d

# 5. Gere a chave da aplicação
./vendor/bin/sail artisan key:generate

# 6. Rode as migrations e os seeders
./vendor/bin/sail artisan migrate --seed

# 7. Instale e compile os assets
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

Acesse:

| Serviço | URL |
| --- | --- |
| Site | <http://laravel.test> |
| Painel | <http://laravel.test/admin> |
| phpMyAdmin | <http://localhost:8080> |
| Mailpit | <http://localhost:8025> |

O seeder cria o usuário administrador a partir das variáveis `ADMIN_NOME`,
`ADMIN_EMAIL` e `ADMIN_PASS` do `.env`.

---

## Configuração

### Banco de dados

```dotenv
DB_CONNECTION=mysql
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=moriah
DB_USERNAME=sail
DB_PASSWORD=password
```

O serviço `mariadb` do `docker-compose.yml` usa o volume `sail-mariadb`, então os
dados persistem entre reinícios. Para recriar do zero:

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

### Armazenamento de mídia (Cloudflare R2)

O disco padrão é o `r2`. As variáveis ficam no `.env`:

```dotenv
FILESYSTEM_DRIVER=r2
R2_ACCOUNT_ID=...
R2_ACCESS_KEY_ID=...
R2_SECRET_ACCESS_KEY=...
R2_BUCKET=...
R2_URL=https://pub-xxxxxxxx.r2.dev
R2_ROOT=moriahtreinamento
R2_REGION=auto
R2_USE_PATH_STYLE_ENDPOINT=false
AWS_PASTA=
```

Pontos importantes:

- `R2_ROOT` é a **subpasta do site dentro do bucket**. O `root` do disco já
  representa essa pasta.
- `AWS_PASTA` deve ficar **vazio**. Os uploads usam `config('filesystems.pasta')`;
  preencher os dois duplica o prefixo no caminho.
- Os caminhos no banco são **relativos** (ex.: `paginas/6/imagem.jpg`) e o
  `Storage::url()` monta a URL pública com `R2_ROOT`.
- A migration `2026_12_07_120000_normaliza_caminhos_de_midia_para_r2` remove o
  prefixo legado `moriah-treinamentos/` das colunas de mídia. Se o bucket de
  produção usar outro layout de pastas, ajuste a configuração antes de executá-la.

Teste rápido de acesso público:

```bash
curl -I "https://pub-xxxxxxxx.r2.dev/moriahtreinamento/..."
```

### E-mail

**Produção (Mailtrap):**

```dotenv
MAIL_MAILER=mailtrap
MAIL_FROM_ADDRESS=fale@moriahtreinamento.com.br
MAIL_FROM_NAME="${APP_NAME}"

MAILTRAP_HOST=live.smtp.mailtrap.io
MAILTRAP_PORT=587
MAILTRAP_USERNAME=api
MAILTRAP_PASSWORD=<token-da-conta-com-o-dominio-verificado>
MAILTRAP_ENCRYPTION=tls
```

> O token precisa ser da **mesma conta** em que `moriahtreinamento.com.br` está
> verificado. Token de outra conta faz o Mailtrap recusar o remetente com
> `550 5.7.1 Sending from domain ... is not allowed`.

**Local (Mailpit):**

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_ENCRYPTION=null
```

Os e-mails capturados aparecem em <http://localhost:8025>.

O formulário de atendimento trata falhas de envio: se o provedor recusar a
mensagem, a API devolve JSON com `error` em vez de HTTP 500. A confirmação ao
visitante é enviada separadamente e não desfaz o envio à equipe.

### Google Analytics

```dotenv
ANALYTICS_PROPERTY_ID=123456789
ANALYTICS_CREDENTIALS_BASE64=<json-da-conta-de-servico-em-base64>
```

A conta de serviço precisa ter acesso de leitura à propriedade GA4. Se a API
falhar, o dashboard mostra um aviso e registra `warning` no log — o restante do
painel continua funcionando.

Gerar o base64 das credenciais:

```bash
base64 -w0 service-account.json
```

---

## Estrutura do projeto

```
app/
├── Http/Controllers/
│   ├── Admin/        # painel administrativo
│   ├── Auth/         # login, registro e recuperação de senha
│   └── Web/          # site público, e-mails e RSS
├── Mail/Web/         # Mailables (atendimento, retorno, alertas)
├── Models/           # Eloquent (Post, Slide, Configuracoes, User, Pedido...)
├── Services/         # regras de negócio (Config, Cidade, Estado, User)
└── Support/          # helpers (Cropper, Seo, Message, RealtimePeriod)

config/
├── adminlte.php      # menu e plugins do painel
├── analytics.php     # GA4
├── filesystems.php   # discos local, public, s3 e r2
└── mail.php          # mailers smtp, ses, mailtrap, etc.

database/
├── migrations/       # 25 migrations
└── seeders/          # admin, configurações, cidades/estados, posts

resources/views/
├── admin/            # telas do painel
├── web/default/      # site público
└── emails/           # templates de e-mail

routes/web.php        # rotas do site e do painel
public/frontend/      # assets do site
public/backend/       # assets do painel
```

O projeto mantém a **estrutura clássica do Laravel 10** (`app/Http/Kernel.php`,
`app/Exceptions/Handler.php`, providers em `config/app.php`), suportada pelo
Laravel 11+. Não migre o esqueleto sem necessidade.

---

## Rotas principais

### Site

| Método | Rota | Descrição |
| --- | --- | --- |
| GET | `/` | Home |
| GET | `/blog` | Lista de artigos |
| GET | `/blog/artigo/{slug}` | Artigo |
| GET | `/galerias` | Galerias |
| GET | `/galeria/{slug}` | Álbum |
| GET | `/pagina/{slug}` | Página institucional |
| GET/POST | `/pesquisa` | Busca |
| GET | `/atendimento` | Formulário de atendimento |
| GET | `/sendEmail` | Envio do formulário |
| GET | `/sendNewsletter` | Inscrição na newsletter |
| GET | `/feed` | RSS |
| GET | `/sitemap` | Sitemap |
| GET | `/enquetemasculino` | Enquete masculina |
| GET | `/enquetefeminino` | Enquete feminina |

### Painel (`auth`)

| Rota | Descrição |
| --- | --- |
| `/admin` | Dashboard |
| `/admin/configuracoes` | Configurações do site |
| `/admin/menus` | Menu do site |
| `/admin/planos` | Planos |
| `/admin/pedidos` | Pedidos |
| `/admin/usuarios` | Usuários |
| `/admin/posts/*` | Artigos, páginas e categorias |
| `/admin/slides` | Banners |
| `/admin/galerias` | Galerias |
| `/admin/parceiros` | Parceiros |
| `/admin/listas` | Listas de newsletter |
| `/admin/email/enviar-email` | Envio de e-mail |
| `/admin/gerarxml` | Gerar sitemap |

Liste todas as rotas com:

```bash
./vendor/bin/sail artisan route:list
```

> Algumas rotas herdadas de versões anteriores (notícias, acomodações, reservas)
> continuam declaradas em `routes/web.php` sem método correspondente no
> `WebController`. Elas não fazem parte do fluxo atual; ao limpar o arquivo de
> rotas, confirme antes quais são usadas pelo site ou por integrações.

---

## Comandos úteis

```bash
# Containers
./vendor/bin/sail up -d
./vendor/bin/sail down
./vendor/bin/sail ps

# Artisan
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail artisan route:list
./vendor/bin/sail artisan tinker

# Composer / npm
./vendor/bin/sail composer install
./vendor/bin/sail composer update
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
./vendor/bin/sail npm run prod

# Logs
./vendor/bin/sail logs -f laravel.test
tail -f storage/logs/laravel.log
```

> Ao alterar `config/` ou variáveis do `.env`, rode
> `./vendor/bin/sail artisan optimize:clear` para limpar o cache de configuração.

---

## Testes

```bash
./vendor/bin/sail test
```

A suíte cobre a home e o formulário de atendimento (sucesso e falha de e-mail).
Para rodar um teste específico:

```bash
./vendor/bin/sail test --filter=AtendimentoFormTest
```

Verificações úteis antes de commitar:

```bash
./vendor/bin/sail artisan view:cache
./vendor/bin/sail test
git diff --check
```

---

## Solução de problemas

| Sintoma | Causa provável | Solução |
| --- | --- | --- |
| `could not find driver` ao rodar Artisan | Comando executado no host, sem `pdo_mysql` | Use `./vendor/bin/sail artisan ...` |
| Erro 500 no formulário de atendimento | Provedor de e-mail recusou o remetente | Confira `MAIL_FROM_ADDRESS` e o token do Mailtrap; veja o log |
| `550 5.7.1 Sending from domain ... is not allowed` | Token de outra conta no Mailtrap | Use o token da conta em que o domínio está verificado |
| Imagens não aparecem | Caminho duplicado no R2 (`R2_ROOT` + `AWS_PASTA`) | Deixe `AWS_PASTA` vazio e confira os caminhos no banco |
| Configuração alterada não tem efeito | Cache de config | `./vendor/bin/sail artisan optimize:clear` |
| Dashboard sem dados do Analytics | Conta de serviço sem acesso à propriedade GA4 | Compartilhe a propriedade com o e-mail da conta de serviço |
| Container não sobe | Porta 80/3306/8080 ocupada | Ajuste `APP_PORT`, `FORWARD_DB_PORT` ou pare o serviço conflitante |

---

## Documentação do projeto

| Arquivo | Conteúdo |
| --- | --- |
| [`HISTORICO.md`](HISTORICO.md) | Linha do tempo, upgrades de framework e decisões técnicas |
| [`AGENTS.md`](AGENTS.md) | Regras rápidas para agentes/desenvolvedores |
| [`.opencode/agents/moriah-laravel.md`](.opencode/agents/moriah-laravel.md) | Agente especializado no projeto |
| [`.env.example`](.env.example) | Variáveis de ambiente documentadas |

### Convenções

- **Português** nos textos de interface, mensagens e commits.
- **Uma major por commit** em upgrades de framework, com substituições
  documentadas em `HISTORICO.md`.
- Preserve rotas, views, namespaces e compatibilidade com o banco existente.
- Nunca versione `.env`, credenciais, `vendor`, `node_modules` ou arquivos gerados.
- Rode `./vendor/bin/sail test` após mudanças e `optimize:clear` ao mexer em config.

---

Projeto privado da **Moriah Treinamentos**. Todos os direitos reservados.
