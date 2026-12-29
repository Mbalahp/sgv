# Documentação do Sistema — SGV

- **Aplicação:** SGV — loja online e sistema administrativo de vendas e stock.
- **Framework:** Laravel 13.44.1 · PHP 8.3 · Laravel Fortify 1.45.0.
- **Outras dependências:** Laravel Passkeys 0.3.1 · Dompdf 3.1 · Vite 8 · Tailwind CSS 4.
- **Base de dados:** definida por `DB_CONNECTION`; o `.env.example` usa SQLite.
- **Actualização:** 29 de Dezembro de 2026.

> Esta documentação descreve o código existente no repositório. As configurações e os dados podem variar entre ambientes.

## Índice

1. [Visão geral e arquitectura](#visao-geral)
2. [Catálogo de vistas Blade](#vistas-blade)
3. [Rotas e fluxos operacionais](#rotas-fluxos)
4. [Autenticação e permissões](#autenticacao-permissoes)
5. [Base de dados](#base-dados)
6. [Instalação e execução](#instalacao)
7. [Limitações actuais a considerar](#limitacoes)

<a id="visao-geral"></a>
## 1. Visão geral e arquitectura

O projecto reúne uma loja pública e um painel administrativo. A loja apresenta o catálogo, mantém o carrinho na sessão e recebe encomendas. O painel gere produtos, stock, vendas presenciais, encomendas online, fornecedores, clientes, funcionários, perfis de acesso e actividade.

| Área | Implementação |
| --- | --- |
| Backend | Laravel 13, PHP 8.3, Eloquent ORM e rotas web. |
| Autenticação | Laravel Fortify; contas inactivas não autenticam. As contas administrativas são associadas a um perfil e, para registar vendas, a um funcionário. |
| Autorização | Middleware `permission`, catálogo em `config/permissions.php` e permissões guardadas por perfil. |
| Base de dados | Ligação configurável por ambiente. O exemplo de configuração usa SQLite; o sistema também pode ser configurado para outro driver suportado. |
| Interface administrativa | Vistas Blade, Bootstrap e assets do tema em `public/build/assets/`. |
| Loja pública | Vistas Blade e assets próprios em `public/siteAssets/`. |
| PDF | Dompdf para relatórios e documentos de produto. |
| Frontend Vite | `vite.config.js` declara `resources/css/app.css` e `resources/js/app.js` como entradas. Os layouts actuais carregam directamente os assets em `public/`. |

### Estrutura principal

| Caminho | Responsabilidade |
| --- | --- |
| `app/Http/Controllers/Admin/` | Dashboard e operações administrativas. |
| `app/Http/Controllers/site/` | Catálogo público, carrinho e checkout. |
| `app/Http/Middleware/EnsureUserHasPermission.php` | Converte nomes de rotas em permissões e bloqueia acessos não autorizados. |
| `app/Models/` | Modelos Eloquent e relações entre utilizadores, produtos, vendas e encomendas. |
| `app/Services/ActivityLogger.php` | Regista eventos de auditoria com utilizador, acção e assunto opcional. |
| `config/permissions.php` | Catálogo de módulos, acções e rótulos de permissões. |
| `database/migrations/` | Criação e evolução do esquema da base de dados. |
| `resources/views/` | Vistas Blade da loja, do painel e da autenticação. |
| `routes/web.php` e `routes/admin.php` | Rotas públicas e administrativas. |

<a id="vistas-blade"></a>
## 2. Catálogo de vistas Blade

As vistas administrativas usam `layouts.admin.main`, que carrega cabeçalho, navegação, barra lateral, assets do painel e o conteúdo de cada módulo. A barra lateral apresenta secções e ligações conforme as permissões do utilizador autenticado.

### 2.1 Layouts e elementos comuns

| Vista | Descrição |
| --- | --- |
| `layouts/admin/main.blade.php` | Layout principal do painel, com assets, navegação partilhada, conteúdo e pontos de extensão para estilos e scripts. |
| `layouts/admin/header.blade.php` | Cabeçalho do painel, pesquisa e menu de utilizador. |
| `layouts/admin/sidebar.blade.php` | Navegação administrativa filtrada por permissões. |
| `layouts/admin/navbar.blade.php` e `layouts/admin/menu.blade.php` | Estruturas adicionais de navegação do tema administrativo. |
| `layouts/admin/auth.blade.php` | Layout das páginas de autenticação. |
| `layouts/admin/footer.blade.php` | Rodapé do layout administrativo. |
| `layouts/site/main.blade.php` | Layout da loja pública; carrega Bootstrap, CSS e JavaScript do site. |
| `layouts/site/header.blade.php` | Cabeçalho da loja, pesquisa, carrinho e ligação para fornecedor. |
| `layouts/site/navbar.blade.php` e `layouts/site/menu.blade.php` | Elementos de navegação do site público. |
| `layouts/site/footer.blade.php` | Rodapé do site e contactos apresentados na interface. |
| `components/alert.blade.php` e `components/form.blade.php` | Vistas auxiliares existentes em `resources/views/components/`. |

### 2.2 Loja pública

| Vista | Rota/uso | Descrição |
| --- | --- | --- |
| `site/home/index.blade.php` | `GET /` e `GET /home` | Página inicial com áreas visuais promocionais e catálogo de produtos paginado. Os produtos sem stock aparecem indisponíveis. |
| `site/cart/index.blade.php` | `GET /carrinho` | Carrinho, quantidades, subtotais, dados de entrega e escolha do método de pagamento. |
| `site/order-confirmation/index.blade.php` | `GET /encomendas/{reference}` | Confirmação pública com referência, estado, pagamento, entrega e linhas da encomenda. |
| `site/register/index.blade.php` | Formulário de fornecedor | Formulário público para pedido de registo de fornecedor. |
| `site/check/index.blade.php` | `GET /check` e resposta de consulta | Consulta do estado de um pedido de fornecedor. |
| `site/code/index.blade.php` | `GET /ficha/{code}` | Ficha imprimível do pedido de fornecedor com código de consulta. |

### 2.3 Painel administrativo

| Módulo | Vistas | Funcionalidade |
| --- | --- | --- |
| Dashboard | `admin/dashboard/dashboard/index.blade.php` | Indicadores de clientes, fornecedores, produtos, stock, vendas e lucro, além do gráfico de vendas e estimativa de compras. |
| Actividade | `admin/activityLogs/list/index.blade.php` | Consulta paginada dos registos de auditoria. |
| Categorias | `admin/categories/{list,create,edit,details,report}/index.blade.php` | Gestão de categorias e relatório PDF. |
| Subcategorias | `admin/subCategories/{list,create,edit,details,report}/index.blade.php` | Gestão de subcategorias ligadas a uma categoria e relatório PDF. |
| Produtos | `admin/products/{list,create,edit,details,report,single-report}/index.blade.php` | Catálogo e stock, filtros, criação e edição, relatório geral e documento PDF individual. |
| Fornecedores | `admin/suppliers/{list,create,edit,details,report}/index.blade.php` | Gestão de fornecedores, estado de aprovação e relatório PDF. |
| Clientes | `admin/clients/{list,create,edit,details,report}/index.blade.php` | Cadastro de clientes para vendas presenciais e relatório PDF. |
| Funcionários | `admin/employees/{list,create,edit}/index.blade.php` | Registos de funcionários, associação a contas e atribuição de perfis de acesso. |
| Perfis de acesso | `admin/roles/{list,create,edit}/index.blade.php` | Criação e edição de perfis e das permissões que podem delegar. |
| Vendas | `admin/sales/{list,create,edit,details,report}/index.blade.php` | Registo, consulta, edição, remoção e relatório PDF de vendas presenciais. |
| Encomendas | `admin/orders/{list,details}/index.blade.php` | Consulta, confirmação ou cancelamento de encomendas da loja online. |

### 2.4 Autenticação e erros

| Vista | Descrição |
| --- | --- |
| `auth/login/index.blade.php` | Início de sessão por email e palavra-passe. |
| `auth/register/index.blade.php` | Vista de registo do Fortify; a funcionalidade de registo público está desactivada na configuração actual. |
| `errors/404.blade.php` e `errors/500.blade.php` | Páginas personalizadas para erros 404 e 500. |

<a id="rotas-fluxos"></a>
## 3. Rotas e fluxos operacionais

### 3.1 Rotas públicas

| Método e caminho | Função |
| --- | --- |
| `GET /`, `GET /home` | Catálogo público. |
| `GET /carrinho` | Apresenta o carrinho da sessão. |
| `POST /carrinho/{product}` | Adiciona produto; limita a quantidade ao stock disponível. |
| `PATCH /carrinho/{product}` | Actualiza a quantidade. |
| `DELETE /carrinho/{product}` | Remove uma linha do carrinho. |
| `POST /encomendas` | Valida e regista uma encomenda; limitado a cinco pedidos por minuto. |
| `GET /encomendas/{reference}` | Apresenta a confirmação da referência `ENC-...`. |
| `GET /check`, `POST /estadoPedido` | Consulta o estado de um pedido de fornecedor. |
| `GET /ficha/{code}` | Apresenta a ficha do pedido de fornecedor. |
| `POST /pedidoFornecedor` | Recebe o pedido público de registo de fornecedor; limitado a cinco pedidos por minuto. |

### 3.2 Rotas administrativas

As rotas administrativas ficam sob o prefixo `/admin` e exigem os middlewares `auth` e `permission`.

| Área | Exemplos de caminhos |
| --- | --- |
| Dashboard | `GET /admin`, `GET /admin/dashboard/chart-data` |
| Produtos | `/admin/products`, `/admin/products/{product}`, `/admin/products/report` |
| Categorias e subcategorias | `/admin/categories/...`, `/admin/subcategories/...` |
| Fornecedores e clientes | `/admin/suppliers/...`, `/admin/clients/...` |
| Funcionários e perfis | `/admin/employees/...`, `/admin/roles/...` |
| Vendas | `/admin/sales/...`, `/admin/sales/report` |
| Encomendas online | `GET /admin/orders`, `GET /admin/orders/{order}`, `PATCH /admin/orders/{order}` |
| Auditoria | `GET /admin/activity-logs` |

Os relatórios administrativos são gerados como PDF com Dompdf. O gráfico do dashboard aceita os períodos `day`, `week`, `month` e `year`.

### 3.3 Venda presencial

1. O funcionário autenticado abre o formulário de venda; a conta precisa de estar associada a um registo de funcionário.
2. Selecciona consumidor final ou cliente registado e adiciona produtos e quantidades.
3. O servidor valida os produtos e o stock, calcula os preços e o total e valida o valor recebido.
4. A venda, as linhas e a redução do stock são gravadas numa transacção. O código do funcionário fica registado como referência histórica.
5. A criação, edição e remoção de vendas registam actividade; ao editar ou remover, o stock anterior é reposto antes de aplicar a alteração.

### 3.4 Encomenda da loja online

1. O carrinho fica guardado na sessão do visitante; quantidades não podem exceder o stock.
2. No checkout, o servidor volta a consultar produtos, preços e stock. O total enviado pelo navegador não é utilizado.
3. A encomenda e as linhas são criadas numa transacção; os preços e nomes ficam copiados nas linhas e o stock é reduzido.
4. A referência é gerada no servidor (`ENC-` mais caracteres aleatórios). A encomenda começa com estado pendente.
5. No painel, a encomenda pode ser confirmada ou cancelada. O cancelamento repõe o stock reservado.

### 3.5 Pedido de fornecedor

O fluxo previsto recolhe os dados da empresa, cria um código de consulta, apresenta uma ficha imprimível e permite consultar o estado. No painel, o fornecedor pode ser aprovado ou rejeitado. As rotas e os campos públicos têm divergências documentadas na secção [Limitações actuais](#limitacoes).

<a id="autenticacao-permissoes"></a>
## 4. Autenticação e permissões

O Laravel Fortify gere início de sessão e fluxos de palavra-passe. A configuração também activa funcionalidades de autenticação de dois factores e passkeys. A criação pública de contas está desactivada; o fluxo administrativo de funcionários pode criar uma conta ou associar uma conta existente.

### 4.1 Perfis e autorização

- `users.role_id` associa uma conta a um registo de `roles`.
- `users.is_active` controla se a conta pode autenticar e receber permissões.
- Perfis comuns guardam as chaves de permissões em JSON.
- O perfil de sistema `Administrador` (`is_system = true`) recebe acesso integral, sem depender da lista JSON.
- O middleware converte o nome da rota para uma permissão e responde com 403 se a rota não tiver mapeamento ou se a conta não possuir a permissão.
- A barra lateral usa as mesmas permissões para mostrar apenas as secções e ligações autorizadas.

### 4.2 Catálogo de permissões

| Módulo | Acções configuradas |
| --- | --- |
| `dashboard` | `view` |
| `employees`, `roles` | `view`, `create`, `update`, `delete` |
| `activity_logs` | `view` |
| `sales`, `products`, `categories`, `subcategories`, `clients`, `suppliers` | `view`, `create`, `update`, `delete`, `report` |
| `orders` | `view`, `update` |

Mapeamento principal de nomes de rota: `index`, `show` e `findByCode` → `view`; `create` e `store` → `create`; `edit`, `update`, `approve` e `reject` → `update`; `destroy` → `delete`; `report` e `singlepdf` → `report`.

### 4.3 Auditoria

`ActivityLogger` guarda o utilizador, a acção, a descrição, o assunto opcional, propriedades adicionais, IP e agente do navegador. O provider da aplicação regista início e fim de sessão; os controladores também registam operações administrativas, incluindo vendas, funcionários e perfis.

<a id="base-dados"></a>
## 5. Base de dados

### 5.1 Relações principais

```mermaid
erDiagram
    ROLES o|--o{ USERS : atribui
    USERS o|--o| EMPLOYEES : associa
    EMPLOYEES o|--o{ SALES : regista
    CLIENTS o|--o{ SALES : identifica
    SALES ||--o{ SALE_ITEMS : contem
    PRODUCTS o|--o{ SALE_ITEMS : vendido
    SUPPLIERS ||--o{ PRODUCTS : fornece
    CATEGORIES ||--o{ SUBCATEGORIES : agrupa
    CATEGORIES ||--o{ PRODUCTS : classifica
    SUBCATEGORIES ||--o{ PRODUCTS : detalha
    ORDERS ||--o{ ORDER_ITEMS : contem
    PRODUCTS o|--o{ ORDER_ITEMS : encomendado
    USERS o|--o{ ACTIVITY_LOGS : executa
    USERS ||--o{ PASSKEYS : possui
```

`activity_logs.subject` é uma relação polimórfica e pode apontar para diferentes modelos. As linhas de venda e encomenda guardam nome e preço como cópia histórica; a associação ao produto pode ser nula.

### 5.2 Tabelas de domínio

| Tabela | Dados principais e relações |
| --- | --- |
| `users` | Nome, email único, hash da palavra-passe, estado activo e `role_id`. Inclui campos Fortify, token de sessão persistente e suporte a sessões e recuperação de palavra-passe. |
| `roles` | Nome único, descrição, permissões JSON e indicador `is_system`. |
| `employees` | Nome, telefone, morada (`adress` no esquema), género, email, código único e `user_id` opcional e único. |
| `suppliers` | Nome, contactos, NIF, código, estado e soft delete. |
| `categories` | Nome único, descrição e soft delete. |
| `subcategories` | Categoria obrigatória, nome único, descrição e soft delete. A categoria é eliminada em cascata na base de dados. |
| `products` | Código interno, código de barras, nome, fornecedor, categoria, subcategoria, preços de compra e venda, quantidade, unidade, datas e marca. Usa soft delete. |
| `clients` | Nome, telefone, NIF opcional e soft delete. |
| `sales` | Cliente opcional, funcionário opcional, código do funcionário, data, total, valor recebido, troco e notas. |
| `sale_items` | Venda, produto opcional, nome copiado, quantidade, preço unitário e total da linha. |
| `orders` | Referência única, dados do cliente, entrega, estado, método e estado de pagamento, dados opcionais do provedor e total. |
| `order_items` | Encomenda, produto opcional, nome copiado, quantidade, preço unitário e total da linha. |
| `activity_logs` | Utilizador opcional, acção, descrição, assunto polimórfico, propriedades, IP e agente do navegador. |
| `passkeys` | Utilizador, nome, identificador e credencial WebAuthn, com data do último uso. |

### 5.3 Tabelas de suporte

As migrações também criam tabelas do Laravel para `migrations`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` e `failed_jobs`.

### 5.4 Consistência e histórico

- Categorias, subcategorias, produtos, fornecedores e clientes usam soft delete.
- As vendas e encomendas guardam o nome do produto e os valores praticados em cada linha.
- A criação de vendas e encomendas bloqueia os produtos durante a transacção para validar stock concorrente.
- Não existe uma tabela de compras/entradas de stock no esquema actual.

<a id="instalacao"></a>
## 6. Instalação e execução

O `composer.json` define um script de preparação que instala dependências, cria `.env` se não existir, gera a chave, executa migrações e instala/compila os assets JavaScript:

```powershell
composer setup
```

Antes de executar a preparação, configure no `.env` a ligação correcta à base de dados. O `.env.example` usa SQLite, sessão e cache na base de dados, fila `database`, envio de email por `log` e pagamento online desactivado.

Para desenvolvimento, o projecto define o script:

```powershell
composer run dev
```

Comandos disponíveis no projecto:

```powershell
php artisan route:list --except-vendor
php artisan migrate
npm run build
composer test
```

O repositório não contém credenciais padrão de administrador. O `DatabaseSeeder` chama uma factory de utilizador, mas actualmente só existe `SubcategoryFactory.php` em `database/factories/`; não se deve assumir que a seed prepara uma conta administrativa.

<a id="limitacoes"></a>
## 7. Limitações actuais a considerar

1. **Pagamento online:** `PAYMENT_ONLINE_ENABLED` é falso por omissão e não há provedor configurado no exemplo. O checkout só deve ser considerado com pagamento online depois da integração e configuração do provedor.
2. **Indicadores de compras e lucro:** o gráfico de compras estima valores a partir de produtos criados no período e do stock actual, pois não há tabela de compras. O cálculo de lucro histórico usa o preço de compra actual do produto, não um custo congelado na data da venda.
3. **Bootstrap de utilizadores:** não são fornecidas credenciais iniciais. A factory chamada pelo `DatabaseSeeder` não está presente na pasta `database/factories/`; o processo de criação da conta administrativa inicial precisa de ser preparado separadamente.
4. **Testes automatizados:** `tests/` contém apenas testes de exemplo; ainda não representa cobertura funcional dos módulos descritos.

O fluxo público de candidatura a fornecedor usa a rota própria `registerForn`, independente do registo público de contas do Fortify.
