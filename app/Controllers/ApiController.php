<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Usuario;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Caixa;

/**
 * Controller da API REST — retorna apenas JSON.
 */
class ApiController extends Controller
{
    // =========================================================================
    // AUTH
    // =========================================================================

    // POST /api/login
    public function login(): void
    {
        $data     = $this->getJson();
        $email    = trim($data['email'] ?? '');
        $senha    = $data['senha'] ?? '';

        if (!$email || !$senha) {
            $this->json(['error' => 'E-mail e senha são obrigatórios.'], 422);
        }

        $usuarioModel = new Usuario();
        $usuario      = $usuarioModel->findByEmail($email);

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $this->json(['error' => 'Credenciais inválidas.'], 401);
        }

        if (!$usuario['ativo']) {
            $this->json(['error' => 'Conta desativada.'], 403);
        }

        $token = Auth::generateToken([
            'sub'        => $usuario['id'],
            'empresa_id' => $usuario['empresa_id'],
            'perfil'     => $usuario['perfil'],
        ]);

        $this->json([
            'token'   => $token,
            'usuario' => [
                'id'     => $usuario['id'],
                'nome'   => $usuario['nome'],
                'email'  => $usuario['email'],
                'perfil' => $usuario['perfil'],
            ],
        ]);
    }

    // POST /api/register
    public function register(): void
    {
        $data = $this->getJson();

        $empresaNome = trim($data['empresa_nome'] ?? '');
        $nome        = trim($data['nome'] ?? '');
        $email       = trim($data['email'] ?? '');
        $senha       = $data['senha'] ?? '';

        if (!$empresaNome || !$nome || !$email || !$senha) {
            $this->json(['error' => 'Todos os campos são obrigatórios.'], 422);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->json(['error' => 'E-mail inválido.'], 422);
        }

        if (strlen($senha) < 8) {
            $this->json(['error' => 'Senha deve ter ao menos 8 caracteres.'], 422);
        }

        $usuarioModel = new Usuario();
        if ($usuarioModel->findByEmail($email)) {
            $this->json(['error' => 'E-mail já cadastrado.'], 409);
        }

        $empresaModel = new \App\Models\Empresa();
        $empresaId    = $empresaModel->create(['nome' => $empresaNome, 'ativo' => true, 'plano' => 'basico']);

        $usuarioModel->create([
            'empresa_id' => $empresaId,
            'nome'       => $nome,
            'email'      => $email,
            'senha'      => password_hash($senha, PASSWORD_BCRYPT),
            'perfil'     => 'admin',
            'ativo'      => true,
            'tema'       => 'light',
        ]);

        $this->json(['message' => 'Conta criada com sucesso.'], 201);
    }

    // =========================================================================
    // CLIENTES
    // =========================================================================

    public function clientes(): void
    {
        $payload   = $this->requireJwt();
        $model     = new Cliente();
        $clientes  = $model->findByEmpresa($payload['empresa_id'], $this->input('busca', ''));
        $this->json($clientes);
    }

    public function criarCliente(): void
    {
        $payload = $this->requireJwt();
        $data    = $this->getJson();
        $data['empresa_id'] = $payload['empresa_id'];
        $data['ativo']      = true;

        if (empty($data['nome'])) {
            $this->json(['error' => 'Nome é obrigatório.'], 422);
        }

        $model = new Cliente();
        $id    = $model->create($data);
        $this->json(['id' => $id, 'message' => 'Cliente criado.'], 201);
    }

    public function atualizarCliente(string $id): void
    {
        $payload = $this->requireJwt();
        $data    = $this->getJson();
        $model   = new Cliente();
        $cliente = $model->findOne(['id' => (int) $id, 'empresa_id' => $payload['empresa_id']]);

        if (!$cliente) {
            $this->json(['error' => 'Cliente não encontrado.'], 404);
        }

        $model->update((int) $id, $data);
        $this->json(['message' => 'Cliente atualizado.']);
    }

    public function deletarCliente(string $id): void
    {
        $payload = $this->requireJwt();
        $model   = new Cliente();
        $cliente = $model->findOne(['id' => (int) $id, 'empresa_id' => $payload['empresa_id']]);

        if (!$cliente) {
            $this->json(['error' => 'Cliente não encontrado.'], 404);
        }

        $model->update((int) $id, ['ativo' => false]);
        $this->json(['message' => 'Cliente removido.']);
    }

    // =========================================================================
    // PRODUTOS
    // =========================================================================

    public function produtos(): void
    {
        $payload  = $this->requireJwt();
        $model    = new Produto();
        $produtos = $model->findByEmpresa($payload['empresa_id'], $this->input('busca', ''));
        $this->json($produtos);
    }

    public function criarProduto(): void
    {
        $payload = $this->requireJwt();
        $data    = $this->getJson();
        $data['empresa_id'] = $payload['empresa_id'];
        $data['ativo']      = true;

        if (empty($data['nome'])) {
            $this->json(['error' => 'Nome é obrigatório.'], 422);
        }

        $model = new Produto();
        $id    = $model->create($data);
        $this->json(['id' => $id, 'message' => 'Produto criado.'], 201);
    }

    public function atualizarProduto(string $id): void
    {
        $payload = $this->requireJwt();
        $data    = $this->getJson();
        $model   = new Produto();
        $produto = $model->findOne(['id' => (int) $id, 'empresa_id' => $payload['empresa_id']]);

        if (!$produto) {
            $this->json(['error' => 'Produto não encontrado.'], 404);
        }

        $model->update((int) $id, $data);
        $this->json(['message' => 'Produto atualizado.']);
    }

    public function deletarProduto(string $id): void
    {
        $payload = $this->requireJwt();
        $model   = new Produto();
        $produto = $model->findOne(['id' => (int) $id, 'empresa_id' => $payload['empresa_id']]);

        if (!$produto) {
            $this->json(['error' => 'Produto não encontrado.'], 404);
        }

        $model->update((int) $id, ['ativo' => false]);
        $this->json(['message' => 'Produto removido.']);
    }

    // =========================================================================
    // VENDAS
    // =========================================================================

    public function vendas(): void
    {
        $payload = $this->requireJwt();
        $model   = new Venda();
        $vendas  = $model->findByEmpresa($payload['empresa_id']);
        $this->json($vendas);
    }

    public function venda(string $id): void
    {
        $payload = $this->requireJwt();
        $model   = new Venda();
        $venda   = $model->findByIdCompleto((int) $id, $payload['empresa_id']);

        if (!$venda) {
            $this->json(['error' => 'Venda não encontrada.'], 404);
        }

        $itemModel = new VendaItem();
        $venda['itens'] = $itemModel->findByVenda($venda['id']);
        $this->json($venda);
    }

    public function criarVenda(): void
    {
        $payload = $this->requireJwt();
        $data    = $this->getJson();

        if (empty($data['itens'])) {
            $this->json(['error' => 'Itens são obrigatórios.'], 422);
        }

        $vendaModel  = new Venda();
        $itemModel   = new VendaItem();
        $produtoModel = new Produto();
        $caixaModel  = new Caixa();

        $subtotal    = 0;
        $itensParsed = [];

        foreach ($data['itens'] as $item) {
            $produto = $produtoModel->findOne(['id' => $item['produto_id'], 'empresa_id' => $payload['empresa_id']]);
            if (!$produto) {
                continue;
            }
            $precoUnit    = (float) $produto['preco_venda'];
            $quantidade   = (int) $item['quantidade'];
            $itemTotal    = $precoUnit * $quantidade;
            $subtotal    += $itemTotal;
            $itensParsed[] = ['produto_id' => $produto['id'], 'quantidade' => $quantidade, 'preco_unitario' => $precoUnit, 'subtotal' => $itemTotal];
        }

        $desconto   = (float) ($data['desconto'] ?? 0);
        $valorTotal = max(0, $subtotal - $desconto);

        $vendaId = $vendaModel->create([
            'empresa_id'      => $payload['empresa_id'],
            'cliente_id'      => $data['cliente_id'] ?? null,
            'usuario_id'      => $payload['sub'],
            'data_venda'      => date('Y-m-d H:i:s'),
            'valor_subtotal'  => $subtotal,
            'desconto'        => $desconto,
            'valor_total'     => $valorTotal,
            'forma_pagamento' => $data['forma_pagamento'] ?? 'dinheiro',
            'status'          => 'concluida',
            'observacao'      => $data['observacao'] ?? '',
        ]);

        foreach ($itensParsed as $item) {
            $item['venda_id'] = $vendaId;
            $itemModel->create($item);
            $produtoModel->atualizarEstoque($item['produto_id'], $item['quantidade']);
        }

        $caixaModel->create([
            'empresa_id'        => $payload['empresa_id'],
            'usuario_id'        => $payload['sub'],
            'tipo'              => 'entrada',
            'categoria'         => 'venda',
            'descricao'         => "Venda #{$vendaId}",
            'valor'             => $valorTotal,
            'data_movimentacao' => date('Y-m-d H:i:s'),
            'referencia_id'     => $vendaId,
            'referencia_tipo'   => 'venda',
        ]);

        $this->json(['id' => $vendaId, 'message' => 'Venda registrada.'], 201);
    }

    // =========================================================================
    // CAIXA
    // =========================================================================

    public function caixa(): void
    {
        $payload       = $this->requireJwt();
        $model         = new Caixa();
        $movimentacoes = $model->findByEmpresa($payload['empresa_id']);
        $this->json($movimentacoes);
    }

    public function criarCaixa(): void
    {
        $payload = $this->requireJwt();
        $data    = $this->getJson();
        $data['empresa_id']        = $payload['empresa_id'];
        $data['usuario_id']        = $payload['sub'];
        $data['data_movimentacao'] = $data['data_movimentacao'] ?? date('Y-m-d H:i:s');

        $model = new Caixa();
        $id    = $model->create($data);
        $this->json(['id' => $id, 'message' => 'Movimentação registrada.'], 201);
    }

    // =========================================================================
    // Helpers
    // =========================================================================

    private function requireJwt(): array
    {
        $token   = Auth::getTokenFromRequest();
        $payload = $token ? Auth::validateToken($token) : null;

        if (!$payload) {
            $this->json(['error' => 'Token inválido ou expirado.'], 401);
        }

        return $payload;
    }
}
