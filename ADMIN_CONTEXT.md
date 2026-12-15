# QRPoupe Admin — Contexto Completo para Desenvolvimento

## O que é o QRPoupe

QRPoupe é um aplicativo mobile que permite ao usuário escanear o QR Code de uma Nota Fiscal de supermercado. O app processa automaticamente os produtos, preços e informações da loja, permitindo:

- Acompanhar histórico de preços por produto
- Comparar preços entre mercados próximos
- Criar alertas de preço (notifica quando um produto atinge o preço alvo)
- Gamificação com XP e conquistas

Site: https://qrpoupe.com.br

---

## Arquitetura do Sistema

| Projeto | Stack | Status |
|---|---|---|
| `qrpoupe` (backend + mobile) | NestJS + React Native | Em desenvolvimento |
| `qrpoupe-admin` | Laravel 12 + Filament 5 | Em desenvolvimento |
| Landing page | HTML/CSS estático | Publicado em qrpoupe.com.br |

---

## Backend (NestJS)

- **Framework:** NestJS
- **Banco:** PostgreSQL (via Docker)
- **ORM:** Prisma
- **Fila:** BullMQ + Redis
- **Autenticação:** JWT + Google OAuth

### Módulos existentes:
- `auth` — registro, login, JWT, Google OAuth, forgot/reset password
- `invoices` — processamento de NF-e via QR Code (SEFAZ-SP via Puppeteer)
- `products` — listagem, busca, detalhes, histórico de preços
- `search` — busca de lojas próximas com preço total da lista (PostGIS)
- `alerts` — alertas de preço por produto, notificações
- `stores` — listagem de lojas próximas
- `gamification` — XP, níveis, conquistas

### Workers assíncronos (BullMQ):
- `NfeWorker` — processa a NF-e: consulta SEFAZ, extrai itens, salva preços
- `EnrichWorker` — enriquece produtos sem nome/imagem via OpenFoodFacts API
- `GeoWorker` — geocodifica endereços de lojas

---

## Banco de Dados — Schema Completo

O banco é PostgreSQL gerenciado pelo Prisma (backend NestJS). O admin Laravel **não cria migrations** — apenas mapeia as tabelas existentes via Models.

### Tabelas:

#### `users`
| Campo | Tipo | Observação |
|---|---|---|
| id | uuid PK | |
| name | varchar(200) | |
| email | varchar(255) unique | |
| password_hash | varchar(255) nullable | null = login Google |
| google_id | varchar(100) nullable unique | |
| avatar_url | varchar(500) nullable | |
| lat | decimal(10,8) nullable | |
| lng | decimal(11,8) nullable | |
| xp | int default 0 | |
| level | int default 1 | |
| is_admin | boolean default false | acesso ao painel admin |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

#### `stores`
| Campo | Tipo | Observação |
|---|---|---|
| id | uuid PK | |
| cnpj | varchar(14) unique | |
| name | varchar(300) | |
| address | varchar(500) nullable | |
| city | varchar(100) nullable | |
| state | char(2) nullable | |
| lat | decimal(10,8) nullable | |
| lng | decimal(11,8) nullable | |
| geocoded | boolean default false | |
| zip_code | varchar(8) nullable | |
| cnae | varchar(7) nullable | |
| logo_url | varchar(500) nullable | upload via painel admin |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

#### `products`
| Campo | Tipo | Observação |
|---|---|---|
| id | uuid PK | |
| ean | varchar(14) nullable unique | |
| ncm | varchar(8) nullable | |
| brand_id | uuid nullable FK | → brands |
| category_id | uuid nullable FK | → categories |
| name | varchar(300) nullable | preenchido pelo EnrichWorker |
| name_fallback | varchar(300) nullable | nome da NF-e |
| unit | varchar(20) default 'un' | |
| image_url | varchar(500) nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

#### `brands`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| name | varchar(200) unique |
| country | varchar(100) nullable |
| created_at | timestamp |
| updated_at | timestamp |
| deleted_at | timestamp nullable |

#### `categories`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| name | varchar(100) unique |
| ncm_prefixes | text default '' |
| created_at | timestamp |
| updated_at | timestamp |

#### `invoices`
| Campo | Tipo | Observação |
|---|---|---|
| id | uuid PK | |
| user_id | uuid FK | → users |
| store_id | uuid nullable FK | → stores |
| nfe_key | varchar(44) nullable unique | |
| nfe_url | varchar(500) nullable | |
| purchase_date | date nullable | |
| total_value | decimal(10,2) nullable | |
| items_total | int default 0 | |
| items_imported | int default 0 | |
| items_ignored | int default 0 | |
| status | enum | processing / done / error / duplicate |
| error_message | text nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

#### `prices`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| product_id | uuid FK → products |
| store_id | uuid FK → stores |
| invoice_id | uuid FK → invoices |
| price | decimal(10,2) |
| quantity | decimal(10,4) default 1 |
| unit_price | decimal(10,4) |
| observed_at | timestamp |

#### `price_alerts`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| user_id | uuid FK → users |
| product_id | uuid FK → products |
| target_price | decimal(10,2) |
| radius_km | decimal(5,1) default 10 |
| active | boolean default true |
| last_sent_at | timestamp nullable |
| created_at | timestamp |
| updated_at | timestamp |
| deleted_at | timestamp nullable |

#### `notifications`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| user_id | uuid FK → users |
| alert_id | uuid FK → price_alerts |
| message | text |
| read | boolean default false |
| created_at | timestamp |
| updated_at | timestamp |

#### `price_history_monthly`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| product_id | uuid FK → products |
| store_id | uuid FK → stores |
| year | smallint |
| month | smallint |
| avg_price | decimal(10,4) |
| min_price | decimal(10,4) |
| max_price | decimal(10,4) |
| sample_count | int default 1 |
| created_at | timestamp |

#### `xp_history`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| user_id | uuid FK → users |
| xp | int |
| reason | varchar(100) |
| created_at | timestamp |

#### `achievements`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| key | varchar(50) unique |
| name | varchar(100) |
| description | varchar(300) |
| xp_reward | int default 0 |
| created_at | timestamp |

#### `user_achievements`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| user_id | uuid FK → users |
| achievement_id | uuid FK → achievements |
| unlocked_at | timestamp |

#### `password_reset_tokens`
| Campo | Tipo |
|---|---|
| id | uuid PK |
| user_id | uuid FK → users |
| token | varchar(6) |
| expires_at | timestamp |
| used | boolean default false |
| created_at | timestamp |

---

## Painel Admin — qrpoupe-admin

### Stack
| | |
|---|---|
| **Framework** | Laravel 12 |
| **PHP** | 8.3 |
| **Banco** | PostgreSQL (mesmo banco do backend NestJS) |
| **UI** | Filament 5 |
| **Deploy** | Projeto e servidor separados do backend |

### O que já foi feito

#### Infraestrutura
- Laravel 12 criado, Filament 5 instalado e configurado
- `.env` configurado com PostgreSQL (`SESSION_DRIVER=file`, `CACHE_STORE=file`)
- `APP_URL=http://localhost:8000` (ajustar em produção)
- Cores da marca configuradas no `AdminPanelProvider` (`#2D7A4F`)
- Tema CSS em `resources/css/filament/admin/theme.css`
- Sidebar colapsável (`sidebarCollapsibleOnDesktop`)
- Tradução PT-BR via `vendor:publish --tag=filament-translations`

#### Autenticação
- Campo `is_admin` na tabela `users` controla acesso ao painel
- `canAccessPanel()` implementado no `User` model
- `AdminUserProvider` filtra usuários com `is_admin = false` antes da verificação de senha
- `FlexibleBcryptHasher` resolve incompatibilidade entre `$2b$` (NestJS) e `$2y$` (Laravel)
- Admin não pode remover o próprio `is_admin` pelo painel

#### Models criados
Todos com `HasUuids`, `$keyType = 'string'`, `$incrementing = false`.
Soft deletes em: `User`, `Store`, `Product`, `Invoice`, `PriceAlert`, `Brand`.
Tabelas com nome fora do padrão Laravel: `XpHistory` (`xp_history`), `PriceHistoryMonthly` (`price_history_monthly`).

#### Resources Filament

| Resource | Operações | Observações |
|---|---|---|
| `StoreResource` | Listar, Editar | Upload de logo, sem criação (lojas vêm das NF-e) |
| `ProductResource` | Listar, Editar | Upload de imagem, destaque para produtos sem nome |
| `UserResource` | Listar, Editar | Sem edição de senha, proteção de is_admin próprio |
| `InvoiceResource` | Listar, Visualizar | Somente leitura, itens via RelationManager |
| `PriceAlertResource` | Listar, Visualizar | Somente leitura |
| `AchievementResource` | CRUD completo | Validação FK no delete (user_achievements) |
| `CategoryResource` | CRUD completo | Validação FK no delete (products) |
| `BrandResource` | CRUD completo | Validação FK no delete (products) |

#### Dashboard — Widgets
- `StatsOverview` — 6 cards: Usuários, Lojas, Produtos, Alertas ativos, NFs, Produtos sem nome
- `InvoicesChart` — barras por dia (últimos 30 dias), agrupado por status
- `TopStoresChart` — barras horizontais, top 10 lojas por NFs processadas
- `ProductEnrichmentChart` — doughnut: com/sem nome e imagem

#### Ordem do menu lateral (navigationSort)
1. Alertas de Preço
2. Categorias
3. Conquistas
4. Lojas
5. Marcas
6. Notas Fiscais
7. Produtos
8. Usuários

---

## Observações Importantes

- **Nunca criar migrations no admin** — o schema é gerenciado pelo Prisma no backend NestJS
- **Todos os IDs são UUID** — `HasUuids`, `$keyType = 'string'`, `$incrementing = false` em todos os Models
- **Soft deletes** — `users`, `stores`, `products`, `invoices`, `price_alerts`, `brands` têm `deleted_at`
- **Filament 5** usa `Schema` (não `Form`) no `form()`, `->components([])` (não `->schema([])`), e todas as Actions ficam em `Filament\Actions\*`
- **`$navigationIcon`** deve ser tipado como `\BackedEnum|string|null` e usar o enum `Heroicon::` (ex: `Heroicon::OutlinedBuildingStorefront`)
- **Upload de imagens** — disco `public`, `php artisan storage:link` já executado. Destino final (S3 etc.) ainda não definido
- **Senhas** — NestJS usa bcrypt `$2b$`, Laravel usa `$2y$`. O `FlexibleBcryptHasher` faz a compatibilidade
- **`is_admin`** — campo booleano na tabela `users`. Usuários do app têm `false`. Admins do painel têm `true`
