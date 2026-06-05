<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Caixa;

class VendaController extends Controller
{
    private Venda $vendaModel;
    private VendaItem $itemModel;
    private Cliente $clienteModel;
    private Produto $produtoModel;
    private Caixa $caixaModel;

    public function __construct()
    {
        $this->vendaModel   = new Venda();
        $this->itemModel    = new VendaItem();
        $this->clienteModel = new Cliente();
        $this->produtoModel = new Produto();
        $this->caixaModel   = new Caixa();
    }

    // GET /vendas
    public function index(): void
    {
        $empresaId = Auth::empresaId();
        $filtros   = [
            'data_inicio'     => $this->input('data_inicio', ''),
            'data_fim'        => $this->input('data_fim', ''),
            'status'          => $this->input('status', ''),
            'forma_pagamento' => $this->input('forma_pagamento', ''),
        ];

        $vendas = $this->vendaModel->findByEmpresa($empresaId, $filtros);

        $this->view('vendas.index', [
            'title'   => 'Vendas',
            'vendas'  => $vendas,
            'filtros' => $filtros,
        ]);
    }

    // GET /vendas/nova
    public function create(): void
    {
        $empresaId = Auth::empresaId();
        $clientes  = $this->clienteModel->findByEmpresa($empresaId);
        $produtos  = $this->produtoModel->findByEmpresa($empresaId);

        $this->view('vendas.form', [
            'title'    => 'Nova Venda',
            'clientes' => $clientes,
            'produtos' => $produtos,
        ]);
    }

    // POST /vendas
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/vendas/nova');
        }

        $empresaId      = Auth::empresaId();
        $clienteId      = (int) $this->input('cliente_id', 0);
        $formaPagamento = $this->input('forma_pagamento', '');
        $desconto       = (float) str_replace(',', '.', $this->input('desconto', '0'));
        $observacao     = trim($this->input('observacao', ''));
        $itens          = $_POST['itens'] ?? [];

        if (empty($itens)) {
            $this->flash('error', 'Adicione pelo menos um produto à venda.');
            $this->redirect('/vendas/nova');
        }

        // Calcular totais
        $subtotal = 0;
        $itensParsed = [];
        foreach ($itens as $item) {
            $produtoId  = (int) $item['produto_id'];
            $quantidade = (int) $item['quantidade'];
            $produto    = $this->produtoModel->findOne(['id' => $produtoId, 'empresa_id' => $empresaId]);

            if (!$produto || $quantidade <= 0) {
                continue;
            }

            $precoUnit = (float) $produto['preco_venda'];
            $itemTotal = $precoUnit * $quantidade;
            $subtotal += $itemTotal;

            $itensParsed[] = [
                'produto_id'     => $produtoId,
                'quantidade'     => $quantidade,
                'preco_unitario' => $precoUnit,
                'subtotal'       => $itemTotal,
            ];
        }

        $valorTotal = max(0, $subtotal - $desconto);

        // Criar venda
        $vendaId = $this->vendaModel->create([
            'empresa_id'      => $empresaId,
            'cliente_id'      => $clienteId ?: null,
            'usuario_id'      => Auth::id(),
            'data_venda'      => date('Y-m-d H:i:s'),
            'valor_subtotal'  => $subtotal,
            'desconto'        => $desconto,
            'valor_total'     => $valorTotal,
            'forma_pagamento' => $formaPagamento,
            'status'          => 'concluida',
            'observacao'      => $observacao,
        ]);

        // Criar itens e atualizar estoque
        foreach ($itensParsed as $item) {
            $item['venda_id'] = $vendaId;
            $this->itemModel->create($item);
            $this->produtoModel->atualizarEstoque($item['produto_id'], $item['quantidade']);
        }

        // Registrar entrada no caixa
        $this->caixaModel->create([
            'empresa_id'        => $empresaId,
            'usuario_id'        => Auth::id(),
            'tipo'              => 'entrada',
            'categoria'         => 'venda',
            'descricao'         => "Venda #{$vendaId}",
            'valor'             => $valorTotal,
            'data_movimentacao' => date('Y-m-d H:i:s'),
            'referencia_id'     => $vendaId,
            'referencia_tipo'   => 'venda',
        ]);

        $this->flash('success', 'Venda registrada com sucesso!');
        $this->redirect("/vendas/{$vendaId}");
    }

    // GET /vendas/{id}
    public function show(string $id): void
    {
        $empresaId = Auth::empresaId();
        $venda     = $this->vendaModel->findByIdCompleto((int) $id, $empresaId);

        if (!$venda) {
            $this->flash('error', 'Venda não encontrada.');
            $this->redirect('/vendas');
        }

        $itens = $this->itemModel->findByVenda($venda['id']);

        $this->view('vendas.show', [
            'title' => 'Detalhes da Venda',
            'venda' => $venda,
            'itens' => $itens,
        ]);
    }

    // POST /vendas/{id}/cancelar
    public function cancel(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/vendas');
        }

        $empresaId = Auth::empresaId();
        $venda     = $this->vendaModel->findByIdCompleto((int) $id, $empresaId);

        if (!$venda || $venda['status'] !== 'concluida') {
            $this->flash('error', 'Venda não pode ser cancelada.');
            $this->redirect('/vendas');
        }

        $this->vendaModel->update($venda['id'], ['status' => 'cancelada']);

        // Devolver estoque
        $itens = $this->itemModel->findByVenda($venda['id']);
        foreach ($itens as $item) {
            $this->produtoModel->devolverEstoque($item['produto_id'], $item['quantidade']);
        }

        // Registrar saída no caixa (estorno)
        $this->caixaModel->create([
            'empresa_id'        => $empresaId,
            'usuario_id'        => Auth::id(),
            'tipo'              => 'saida',
            'categoria'         => 'estorno',
            'descricao'         => "Cancelamento Venda #{$venda['id']}",
            'valor'             => $venda['valor_total'],
            'data_movimentacao' => date('Y-m-d H:i:s'),
            'referencia_id'     => $venda['id'],
            'referencia_tipo'   => 'venda_cancelada',
        ]);

        $this->flash('success', 'Venda cancelada com sucesso!');
        $this->redirect('/vendas');
    }
}
