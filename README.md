# QRPoupe — Admin

Painel administrativo do QRPoupe, construído em **Laravel 12 + Filament**. É aqui
que a operação do QRPoupe é **gerenciada**: visualizar e editar lojas, produtos,
usuários, notas fiscais e alertas, subir logos de lojas e imagens de produtos,
acompanhar métricas e moderar os dados que alimentam o app.

> Este é um dos três repositórios do QRPoupe:
> - **[qrpoupe-backend](https://github.com/bandrade93/qrpoupe-backend)** — API + workers (NestJS). Captação de NF-e, processamento, regras de negócio.
> - **[qrpoupe-mobile](https://github.com/bandrade93/qrpoupe-mobile)** — o app do usuário (React Native + Expo).
> - **qrpoupe-admin** (este) — o painel de gestão.

---

## ⚠️ Banco de dados compartilhado (leia antes)

O admin **não tem banco próprio e não cria migrations**. Ele usa o **mesmo
PostgreSQL do backend** e apenas **mapeia as tabelas existentes** via Models do
Eloquent. O schema é propriedade do backend (gerenciado pelo Prisma).

Consequências práticas:

- **Suba o backend primeiro.** As tabelas precisam existir (o backend roda as
  migrations do Prisma). Veja o README do backend.
- Nunca rode `php artisan migrate` aqui para criar/alterar o schema do QRPoupe.
- Todos os IDs são **UUID** e várias tabelas usam **soft delete** — os Models já
  estão configurados para isso.

---

## Stack

- **Laravel** 12 · **PHP** 8.2+
- **Filament** (painel administrativo)
- **PostgreSQL** (o mesmo do backend)
- **Vite** (assets)

---

## Pré-requisitos

- **PHP 8.2+** e **Composer**
- **Node.js** (para compilar os assets com o Vite)
- O **PostgreSQL do backend rodando** (via Docker do `qrpoupe-backend`) e já com
  as migrations aplicadas.

---

## Instalação

```bash
# 1. Dependências
composer install
npm install

# 2. Ambiente
cp .env.example .env        # Windows (PowerShell): copy .env.example .env
php artisan key:generate
```

Edite o `.env` apontando para o **mesmo banco do backend** (valores padrão do
docker-compose do backend):

```env
APP_NAME=QRPoupe Admin
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=qrpoupe
DB_USERNAME=qrpoupe
DB_PASSWORD=qrpoupe_secret
```

Crie um usuário administrador do painel:

```bash
php artisan make:filament-user
```

## Rodando

```bash
# assets (deixe rodando em um terminal)
npm run dev

# servidor (em outro terminal)
php artisan serve
```

Acesse o painel do Filament (por padrão em **`/admin`** — confira a rota em
`app/Providers/Filament/AdminPanelProvider.php`) e faça login com o usuário
criado acima.

---

## Estrutura

```
app/
  Models/                  Models Eloquent que mapeiam as tabelas do backend
                           (Store, Product, User, Invoice, Price, PriceAlert,
                            Brand, Category, Achievement, XpHistory, ...)
  Filament/Resources/      Telas de CRUD do painel (lojas, produtos, usuários,
                           notas, alertas, categorias, marcas, conquistas)
  Providers/Filament/      AdminPanelProvider (tema, cores da marca, rota do painel)
config/  database/  routes/  resources/
```

---

## Observações

- **Sem migrations do QRPoupe aqui** — o schema vem do backend (Prisma).
- IDs **UUID** e **soft deletes** em várias tabelas.
- Uploads (logo de loja, imagem de produto) gravam nos campos `logo_url` /
  `image_url` que já existem nas tabelas.
- Identidade visual: verde da marca (`#2D7A4F`).

---

## Repositórios relacionados

- Backend (API + workers): https://github.com/bandrade93/qrpoupe-backend
- Mobile (app do usuário): https://github.com/bandrade93/qrpoupe-mobile
