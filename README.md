<div align="center">

# 🏊‍♂️🚴‍♂️🏃‍♂️ Sportplan Triathlon

**Plataforma de personal training e assessoria esportiva focada em triathlon.**

Site institucional + blog + painel administrativo, construído em Laravel com foco em performance,
conteúdo e acompanhamento de atletas.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-4E56A6?logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)
![MariaDB](https://img.shields.io/badge/MariaDB-10-003545?logo=mariadb&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Sail-2496ED?logo=docker&logoColor=white)

</div>

---

## 📖 Sobre o projeto

O **Sportplan Triathlon** reúne, em uma única aplicação:

- 🌐 **Site institucional** com páginas de conteúdo, parceiros e captação de leads.
- 📝 **Blog/notícias** com categorias, galerias de imagens e SEO (sitemap, Open Graph).
- 📧 **Newsletter** com listas, categorias e disparo de e-mails.
- 🔐 **Painel administrativo** (AdminLTE) para gerenciar todo o conteúdo.
- 📊 **Dashboard de Analytics** integrado ao Google Analytics 4, com gráficos e indicadores em tempo real.

O domínio evolui para o universo de **assessoria esportiva de triathlon**: atletas, treinadores,
planos de treino, sessões, provas, avaliações e métricas de carga (TSS, CTL, ATL, TSB).

---

## 🧱 Stack

| Camada | Tecnologia |
| --- | --- |
| Linguagem | PHP 8.3 |
| Framework | Laravel 13 |
| Banco de dados | MariaDB 10 |
| Ambiente | Laravel Sail (Docker Compose) |
| Admin | jeroennoten/laravel-adminlte 3.16 (AdminLTE 3) |
| Componentes | Livewire 4 |
| Front-end | Blade + Bootstrap 4 + jQuery + Vite + Tailwind CSS 4 |
| Autenticação/API | Laravel Sanctum |
| Storage | Cloudflare R2 (S3-compatible) |
| Testes | PHPUnit |

---

## ✅ Requisitos

- [Docker](https://docs.docker.com/get-docker/) e Docker Compose
- [Composer](https://getcomposer.org/) (apenas para o primeiro `install`)
- [Node.js](https://nodejs.org/) 20+ e npm (para o build do front-end)

> Não é necessário PHP nem MySQL instalados no host: tudo roda dentro dos containers do Sail.

---

## 🚀 Começando

### 1. Clonar e instalar dependências

```bash
git clone <url-do-repositorio> sportplan
cd sportplan

# dependências PHP
composer install

# dependências JS
npm install
```

### 2. Configurar o ambiente

```bash
cp .env.example .env
php artisan key:generate
```

Ajuste o `.env` conforme a seção [Variáveis de ambiente](#-variáveis-de-ambiente).

### 3. Subir os containers

```bash
./vendor/bin/sail up -d
```

### 4. Preparar o banco

```bash
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan db:seed   # opcional: dados iniciais
```

### 5. Build do front-end

```bash
# build de produção
./vendor/bin/sail npm run build

# ou modo desenvolvimento (hot reload em http://localhost:5173)
./vendor/bin/sail npm run dev
```

### 6. Acessar

| Serviço | URL |
| --- | --- |
| Aplicação | http://localhost (ou `http://laravel.test`) |
| phpMyAdmin | http://localhost:8080 |
| Mailpit (e-mails) | http://localhost:8025 |
| Vite (dev) | http://localhost:5173 |

---

## ⚙️ Variáveis de ambiente

Além das chaves padrão do Laravel (`APP_*`, `DB_*`, `MAIL_*`), o projeto usa:

### Banco de dados

```env
DB_CONNECTION=mysql
DB_HOST=mariadb
DB_PORT=3306
DB_DATABASE=sportplan
DB_USERNAME=sail
DB_PASSWORD=password
```

### Storage (Cloudflare R2)

```env
FILESYSTEM_DRIVER=r2
R2_ACCOUNT_ID=
R2_ACCESS_KEY_ID=
R2_SECRET_ACCESS_KEY=
R2_BUCKET=
R2_URL=
R2_ROOT=
R2_REGION=auto
R2_USE_PATH_STYLE_ENDPOINT=false
```

> Os caminhos gravados no banco já incluem o prefixo `sportplan/`; por isso o disco **não** define `root`.
> Para desenvolvimento local sem R2, use `FILESYSTEM_DRIVER=public`.

### Administrador inicial (seed)

```env
ADMIN_NOME=
ADMIN_EMAIL=
ADMIN_PASS=
```

### Google Analytics 4

```env
ANALYTICS_PROPERTY_ID=123456789
ANALYTICS_CREDENTIALS_BASE64=   # service account JSON em base64
```

Gere o base64 a partir do JSON da service account:

```bash
base64 -w0 service-account-credentials.json
```

### Identidade visual e SEO

```env
LOGOMARCA_WIDTH=
LOGOMARCA_HEIGHT=
FAVEICON_WIDTH=
FAVEICON_HEIGHT=
METAIMG_WIDTH=
METAIMG_HEIGHT=
CLIENT_SOCIAL_FACEBOOK_PAGE=
CLIENT_SOCIAL_INSTAGRAM_PAGE=
CLIENT_SOCIAL_YOUTUBE_PAGE=
DESENVOLVEDOR=
DESENVOLVEDOR_URL=
VERSAO_SISTEMA=
```

---

## 🗂️ Estrutura do projeto

```
app/
├── Console/              # Kernel e comandos artisan
├── Exceptions/           # Handler de exceções
├── Helpers/              # funcoesGlobais.php (autoload via composer)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/        # CRUDs do painel AdminLTE
│   │   ├── Auth/         # login, registro, reset de senha
│   │   └── Web/          # site público, RSS, e-mails
│   ├── Middleware/       # stack HTTP
│   └── Requests/         # form requests
├── Livewire/
│   └── Admin/            # componentes do painel (Analytics)
├── Mail/                 # e-mails Admin/ e Web/
├── Models/               # Eloquent
├── Providers/            # App, Auth, Broadcast, Event, Route
├── Repositories/         # acesso a dados
├── Services/             # regras de negócio
└── Support/              # utilitários (Cropper, SEO, etc.)

config/                   # configs publicadas (adminlte, analytics, ...)
database/
├── migrations/           # migrations incrementais
└── seeders/              # dados iniciais
resources/
├── css/analytics.css     # entrada Tailwind do widget de Analytics
├── views/
│   ├── admin/            # painel AdminLTE
│   ├── livewire/         # views dos componentes Livewire
│   ├── web/              # site público
│   ├── auth/             # autenticação
│   └── emails/           # templates de e-mail
routes/                   # web.php, api.php, console.php, channels.php
tests/                    # PHPUnit (Feature e Unit)
```

---

## 🎨 Front-end (Vite + Tailwind)

- O build é feito pelo **Vite** (`vite.config.js`), com `laravel-vite-plugin` e `@tailwindcss/vite`.
- O único entrypoint atual é `resources/css/analytics.css`, usado pelo widget de Analytics do admin.
- O **Tailwind 4 é carregado sem Preflight** e escopado ao widget, para não conflitar com o Bootstrap 4 / AdminLTE.
  Os componentes usam classes próprias `ga-*` definidas com `@apply`.
- `resources/js/app.js`, `resources/js/bootstrap.js` e `resources/sass/` são legado do Laravel Mix e **não** entram no build.

```bash
./vendor/bin/sail npm run dev     # servidor de desenvolvimento
./vendor/bin/sail npm run build   # build de produção
./vendor/bin/sail npm run watch   # rebuild automático
```

> `@vite` depende de `public/build/manifest.json` (ou de `public/hot` no modo dev).
> Se o `npm run dev` for encerrado abruptamente, remova `public/hot`.

---

## 📊 Analytics (Google Analytics 4)

O dashboard do admin (`/admin`) exibe, via componente Livewire:

- Usuários ativos, visualizações, média diária e melhor dia;
- Novos × recorrentes;
- Evolução diária (gráfico SVG);
- Páginas mais visitadas;
- Origem do tráfego;
- Navegadores, países e sistemas operacionais;
- Filtro de **7 / 30 / 90 dias** e atualização manual.

As respostas da API do GA4 são cacheadas por 24h (`config/analytics.php`).

---

## 🧪 Testes

```bash
./vendor/bin/sail test
# ou
./vendor/bin/sail artisan test
```

Para rodar um teste específico:

```bash
./vendor/bin/sail artisan test --filter=AnalyticsDashboardTest
```

> Os testes de Feature usam o banco configurado no `.env`. Faça backup antes de rodar a suíte
> completa em um banco de desenvolvimento.

---

## 🛠️ Comandos úteis

```bash
# containers
./vendor/bin/sail up -d
./vendor/bin/sail down
./vendor/bin/sail shell

# artisan / composer
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail composer install
./vendor/bin/sail composer validate

# banco
./vendor/bin/sail artisan migrate:fresh --seed   # recria e popula
```

---

## 📏 Convenções de código

- **PHP** no padrão **PSR-12**, com tipagem e `declare(strict_types=1)` quando viável.
- Controllers enxutos: validação em `FormRequest`, regra de negócio em `Service`, consulta em `Repository`.
- Models com `$fillable` explícito, casts e scopes nomeados.
- Migrations **incrementais** e reversíveis (`down()` implementado). Nunca editar migration já aplicada em produção.
- Blade com componentes/estilos AdminLTE; textos em **pt-BR**.
- Nomenclatura de domínio em **português** na interface e **inglês/snake_case** no banco para código novo.
- **Nunca** commitar segredos. O `.env` é local.
- **Nunca** alterar o `.gitignore`.

---

## 📚 Documentação adicional

- [`AGENTS.md`](./AGENTS.md) — contexto do projeto, stack, estrutura e convenções para agentes de IA.
- [`HISTORICO.md`](./HISTORICO.md) — linha do tempo de decisões, upgrades e correções.

---

<div align="center">

Feito com 💙 para quem vive o triathlon.

</div>
