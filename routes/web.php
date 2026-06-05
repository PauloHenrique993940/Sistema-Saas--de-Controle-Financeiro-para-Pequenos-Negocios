<?php

use App\Core\Router;
use App\Middleware\AuthMiddleware;

/** @var Router $router */

// ─── Redirecionamento da raiz ────────────────────────────────────────────────
$router->get('/', function () {
    AuthMiddleware::handle();
    header('Location: /dashboard');
    exit;
});

// ─── Autenticação ────────────────────────────────────────────────────────────
$router->get('/login',              [\App\Controllers\AuthController::class, 'loginForm']);
$router->post('/login',             [\App\Controllers\AuthController::class, 'login']);
$router->get('/logout',             [\App\Controllers\AuthController::class, 'logout']);
$router->get('/registro',           [\App\Controllers\AuthController::class, 'registerForm']);
$router->post('/registro',          [\App\Controllers\AuthController::class, 'register']);
$router->get('/recuperar-senha',    [\App\Controllers\AuthController::class, 'forgotForm']);
$router->post('/recuperar-senha',   [\App\Controllers\AuthController::class, 'forgot']);
$router->get('/redefinir-senha/{token}', [\App\Controllers\AuthController::class, 'resetForm']);
$router->post('/redefinir-senha',   [\App\Controllers\AuthController::class, 'reset']);

// ─── Dashboard ───────────────────────────────────────────────────────────────
$router->get('/dashboard', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\DashboardController())->index();
});

// ─── Clientes ────────────────────────────────────────────────────────────────
$router->get('/clientes', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->index();
});
$router->get('/clientes/novo', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->create();
});
$router->post('/clientes', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->store();
});
$router->get('/clientes/{id}', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->show($id);
});
$router->get('/clientes/{id}/editar', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->edit($id);
});
$router->post('/clientes/{id}', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->update($id);
});
$router->post('/clientes/{id}/excluir', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ClienteController())->destroy($id);
});

// ─── Produtos ────────────────────────────────────────────────────────────────
$router->get('/produtos', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\ProdutoController())->index();
});
$router->get('/produtos/novo', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\ProdutoController())->create();
});
$router->post('/produtos', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\ProdutoController())->store();
});
$router->get('/produtos/{id}/editar', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ProdutoController())->edit($id);
});
$router->post('/produtos/{id}', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ProdutoController())->update($id);
});
$router->post('/produtos/{id}/excluir', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\ProdutoController())->destroy($id);
});

// ─── Vendas ──────────────────────────────────────────────────────────────────
$router->get('/vendas', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\VendaController())->index();
});
$router->get('/vendas/nova', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\VendaController())->create();
});
$router->post('/vendas', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\VendaController())->store();
});
$router->get('/vendas/{id}', function (string $id) {
    AuthMiddleware::handle();
    (new \App\Controllers\VendaController())->show($id);
});
$router->post('/vendas/{id}/cancelar', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\VendaController())->cancel($id);
});

// ─── Caixa ───────────────────────────────────────────────────────────────────
$router->get('/caixa', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\CaixaController())->index();
});
$router->get('/caixa/nova', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\CaixaController())->create();
});
$router->post('/caixa', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\CaixaController())->store();
});
$router->get('/caixa/{id}/editar', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\CaixaController())->edit($id);
});
$router->post('/caixa/{id}', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\CaixaController())->update($id);
});
$router->post('/caixa/{id}/excluir', function (string $id) {
    AuthMiddleware::gerente();
    (new \App\Controllers\CaixaController())->destroy($id);
});

// ─── Relatórios ──────────────────────────────────────────────────────────────
$router->get('/relatorios', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\RelatorioController())->index();
});
$router->get('/relatorios/vendas', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\RelatorioController())->vendas();
});
$router->get('/relatorios/caixa', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\RelatorioController())->caixa();
});
$router->get('/relatorios/vendas/pdf', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\RelatorioController())->vendasPdf();
});
$router->get('/relatorios/vendas/excel', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\RelatorioController())->vendasExcel();
});
$router->get('/relatorios/caixa/pdf', function () {
    AuthMiddleware::gerente();
    (new \App\Controllers\RelatorioController())->caixaPdf();
});

// ─── Usuários ────────────────────────────────────────────────────────────────
$router->get('/usuarios', function () {
    AuthMiddleware::admin();
    (new \App\Controllers\UsuarioController())->index();
});
$router->get('/usuarios/novo', function () {
    AuthMiddleware::admin();
    (new \App\Controllers\UsuarioController())->create();
});
$router->post('/usuarios', function () {
    AuthMiddleware::admin();
    (new \App\Controllers\UsuarioController())->store();
});
$router->get('/usuarios/{id}/editar', function (string $id) {
    AuthMiddleware::admin();
    (new \App\Controllers\UsuarioController())->edit($id);
});
$router->post('/usuarios/{id}', function (string $id) {
    AuthMiddleware::admin();
    (new \App\Controllers\UsuarioController())->update($id);
});

// ─── Perfil ──────────────────────────────────────────────────────────────────
$router->get('/perfil', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\UsuarioController())->profile();
});
$router->post('/perfil', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\UsuarioController())->updateProfile();
});
$router->post('/tema', function () {
    AuthMiddleware::handle();
    (new \App\Controllers\UsuarioController())->toggleTema();
});
