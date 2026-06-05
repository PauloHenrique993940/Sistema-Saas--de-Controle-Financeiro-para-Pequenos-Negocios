<?php

use App\Core\Router;

/** @var Router $router */

// Middleware CORS para a API
$router->get('/api', function () {
    header('Content-Type: application/json');
    echo json_encode([
        'name'    => 'FinancePro API',
        'version' => '1.0',
        'docs'    => '/api/docs',
    ]);
});

// ─── Auth ────────────────────────────────────────────────────────────────────
$router->post('/api/login',    [\App\Controllers\ApiController::class, 'login']);
$router->post('/api/register', [\App\Controllers\ApiController::class, 'register']);

// ─── Clientes ────────────────────────────────────────────────────────────────
$router->get('/api/clientes',         [\App\Controllers\ApiController::class, 'clientes']);
$router->post('/api/clientes',        [\App\Controllers\ApiController::class, 'criarCliente']);
$router->put('/api/clientes/{id}',    [\App\Controllers\ApiController::class, 'atualizarCliente']);
$router->delete('/api/clientes/{id}', [\App\Controllers\ApiController::class, 'deletarCliente']);

// ─── Produtos ────────────────────────────────────────────────────────────────
$router->get('/api/produtos',         [\App\Controllers\ApiController::class, 'produtos']);
$router->post('/api/produtos',        [\App\Controllers\ApiController::class, 'criarProduto']);
$router->put('/api/produtos/{id}',    [\App\Controllers\ApiController::class, 'atualizarProduto']);
$router->delete('/api/produtos/{id}', [\App\Controllers\ApiController::class, 'deletarProduto']);

// ─── Vendas ──────────────────────────────────────────────────────────────────
$router->get('/api/vendas',       [\App\Controllers\ApiController::class, 'vendas']);
$router->post('/api/vendas',      [\App\Controllers\ApiController::class, 'criarVenda']);
$router->get('/api/vendas/{id}',  [\App\Controllers\ApiController::class, 'venda']);

// ─── Fluxo de Caixa ──────────────────────────────────────────────────────────
$router->get('/api/caixa',  [\App\Controllers\ApiController::class, 'caixa']);
$router->post('/api/caixa', [\App\Controllers\ApiController::class, 'criarCaixa']);
