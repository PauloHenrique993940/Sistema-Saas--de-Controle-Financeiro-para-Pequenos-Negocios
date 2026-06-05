# FinancePro

Sistema SaaS para controle financeiro de pequenos negocios, com arquitetura MVC em PHP, autenticacao por sessao/JWT, dashboard, CRUDs operacionais e relatorios.

## 1. Visao Geral

O projeto oferece uma aplicacao web multiempresa com:

- Gestao de clientes, produtos, vendas e caixa.
- Dashboard com indicadores e tabelas de apoio.
- Relatorios com exportacao para PDF/Excel.
- API REST com JWT.
- Controle de permissao por perfil (`admin`, `gerente`, `operador`).

## 2. Stack Tecnologica

- Backend: PHP 8+
- Frontend: Bootstrap 5, Bootstrap Icons, Chart.js
- Banco: PostgreSQL
- Auth API: `firebase/php-jwt`
- Exportacao: `dompdf/dompdf`, `phpoffice/phpspreadsheet`
- Configuracao de ambiente: `vlucas/phpdotenv`
- Mail: `phpmailer/phpmailer`
- Testes: PHPUnit

Dependencias em [composer.json](composer.json).

## 3. Estrutura de Pastas

```text
app/
  Controllers/      # Controladores web e API
  Core/             # Router, Controller, Model, Database, Auth
  Middleware/       # Regras de autenticacao/autorizacao
  Models/           # Camada de dados
  Services/         # Regras de negocio mais complexas
  Views/            # Layouts e telas
assets/
  css/
  js/
database/
  schema.sql
  seeds.sql
public/
  index.php
  uploads/
  assets/           # Copias para uso com php -S -t public
routes/
  web.php
  api.php
```

## 4. Requisitos

- PHP >= 8.0
- Composer
- PostgreSQL 13+ (recomendado)
- Extensoes PHP:
  - `pdo_pgsql`
  - `pgsql`
  - `mbstring`
  - `openssl`
  - `curl`

### Verificacao rapida

```powershell
php --ini
php -m | findstr /I "pdo_pgsql pgsql"
```

## 5. Instalacao e Setup

### 5.1 Instalar dependencias

```bash
composer install
```

### 5.2 Configurar `.env`

Crie `.env` a partir de `.env.example` e ajuste os valores.

Exemplo minimo:

```env
APP_NAME="Controle Financeiro"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=saas_financeiro
DB_USERNAME=postgres
DB_PASSWORD=sua_senha

JWT_SECRET=troque_por_um_segredo_grande
JWT_EXPIRATION=86400
```

### 5.3 Criar banco e popular dados

```sql
CREATE DATABASE saas_financeiro;
```

```bash
psql -U postgres -d saas_financeiro -f database/schema.sql
psql -U postgres -d saas_financeiro -f database/seeds.sql
```

## 6. Executar o Projeto

### Opcao A: Servidor embutido (recomendado para desenvolvimento)

```bash
php -d display_errors=1 -S localhost:8000 -t public
```

Abrir: `http://localhost:8000`

### Opcao B: Apache/Nginx

Configure o document root para `public/`.

## 7. Credenciais de Demonstracao

Se os `seeds` foram aplicados:

- Email: `admin@demo.com`
- Senha: `password`

Usuarios adicionais:

- `gerente@demo.com` / `password`
- `operador@demo.com` / `password`

## 8. Rotas Web

Definidas em [routes/web.php](routes/web.php).

### Autenticacao

- `GET /login`
- `POST /login`
- `GET /logout`
- `GET /registro`
- `POST /registro`
- `GET /recuperar-senha`
- `POST /recuperar-senha`
- `GET /redefinir-senha/{token}`
- `POST /redefinir-senha`

### Modulos principais

- Dashboard: `GET /dashboard`
- Clientes: CRUD em `/clientes`
- Produtos: CRUD em `/produtos`
- Vendas: listagem/criacao/detalhes/cancelamento em `/vendas`
- Caixa: CRUD em `/caixa`
- Relatorios: `/relatorios/*`
- Usuarios (admin): `/usuarios/*`
- Perfil/Tema: `/perfil`, `/tema`

## 9. API REST

Definida em [routes/api.php](routes/api.php).

Base URL: `http://localhost:8000/api`

### Endpoints

- `POST /api/login`
- `POST /api/register`
- `GET /api/clientes`
- `POST /api/clientes`
- `PUT /api/clientes/{id}`
- `DELETE /api/clientes/{id}`
- `GET /api/produtos`
- `POST /api/produtos`
- `PUT /api/produtos/{id}`
- `DELETE /api/produtos/{id}`
- `GET /api/vendas`
- `POST /api/vendas`
- `GET /api/vendas/{id}`
- `GET /api/caixa`
- `POST /api/caixa`

### Autenticacao da API

Header:

```text
Authorization: Bearer <jwt>
```

Exemplo de login:

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@demo.com",
  "senha": "password"
}
```

## 10. Arquitetura e Fluxo

1. Requisicao entra por [public/index.php](public/index.php).
2. Arquivo carrega env/sessao e registra rotas web + api.
3. [app/Core/Router.php](app/Core/Router.php) resolve a rota e executa handler.
4. Controller aplica middleware, validacoes e aciona Models/Services.
5. Model usa [app/Core/Database.php](app/Core/Database.php) com PDO.
6. Resposta retorna como HTML (views) ou JSON (API).

## 11. Permissoes por Perfil

- `admin`:
  - Tudo do sistema
  - Gestao de usuarios
- `gerente`:
  - Clientes, produtos, vendas, caixa e relatorios
- `operador`:
  - Operacoes de venda permitidas pela regra de negocio

Regras concentradas em [app/Middleware/AuthMiddleware.php](app/Middleware/AuthMiddleware.php).

## 12. Seguranca

- CSRF nos formularios web
- Sessao com regeneracao de ID no login
- Senhas com `password_hash`/`password_verify`
- JWT para API
- Queries parametrizadas com PDO
- Escape de saida em views com `htmlspecialchars`
- Isolamento por `empresa_id`

## 13. Testes

Com PHPUnit (quando houver suite em `tests/`):

```bash
composer test
```

## 14. Troubleshooting

### 14.1 Erro: `could not find driver`

O PHP em uso nao esta com PostgreSQL habilitado.

1. Descubra o `php.ini` carregado:

```bash
php --ini
```

2. Habilite no `php.ini`:

```ini
extension=pdo_pgsql
extension=pgsql
```

3. Reinicie servidor web/PHP e valide:

```bash
php -m | findstr /I "pdo_pgsql pgsql"
```

### 14.2 Assets sem estilo com `php -S -t public`

Se `/assets/*` retornar 404, garanta que arquivos existam em `public/assets`.

### 14.3 CRUD nao salva/apaga

- Verifique token CSRF nos formularios.
- Verifique sessao ativa.
- Verifique tipos booleanos no PostgreSQL.

## 15. Boas Praticas para Desenvolvimento

- Sempre apontar servidor para `public/`.
- Manter `.env` fora de versionamento.
- Executar `composer dump-autoload` apos criar novas classes.
- Atualizar esta documentacao quando alterar rotas, schema ou fluxo de auth.

## 16. Licenca

MIT.
