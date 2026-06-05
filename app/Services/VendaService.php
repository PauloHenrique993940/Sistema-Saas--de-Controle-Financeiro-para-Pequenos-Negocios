<?php

namespace App\Services;

use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Produto;
use App\Models\Caixa;
use App\Core\Database;

class VendaService
{
    private Venda $vendaModel;
    private VendaItem $itemModel;
    private Produto $produtoModel;
    private Caixa $caixaModel;

    public function __construct()
    {
        $this->vendaModel   = new Venda();
        $this->itemModel    = new VendaItem();
        $this->produtoModel = new Produto();
        $this->caixaModel   = new Caixa();
    }

    public function processar(array $dados, int $empresaId, int $usuarioId): int
    {
        $db = Database::getInstance();
        $pdo = $db->getConnection();
        $pdo->beginTransaction();

        try {
            $subtotal    = 0;
            $itensParsed = [];

            foreach ($dados['itens'] as $item) {
                $produto = $this->produtoModel->findOne([
                    'id'         => (int) $item['produto_id'],
                    'empresa_id' => $empresaId,
                ]);

                if (!$produto) {
                    throw new \RuntimeException("Produto ID {$item['produto_id']} não encontrado.");
                }

                $quantidade  = (int) $item['quantidade'];
                $precoUnit   = (float) $produto['preco_venda'];
                $itemTotal   = $precoUnit * $quantidade;
                $subtotal   += $itemTotal;

                $itensParsed[] = [
                    'produto_id'     => $produto['id'],
                    'quantidade'     => $quantidade,
                    'preco_unitario' => $precoUnit,
                    'subtotal'       => $itemTotal,
                ];
            }

            $desconto   = (float) ($dados['desconto'] ?? 0);
            $valorTotal = max(0, $subtotal - $desconto);

            $vendaId = $this->vendaModel->create([
                'empresa_id'      => $empresaId,
                'cliente_id'      => $dados['cliente_id'] ?: null,
                'usuario_id'      => $usuarioId,
                'data_venda'      => date('Y-m-d H:i:s'),
                'valor_subtotal'  => $subtotal,
                'desconto'        => $desconto,
                'valor_total'     => $valorTotal,
                'forma_pagamento' => $dados['forma_pagamento'],
                'status'          => 'concluida',
                'observacao'      => $dados['observacao'] ?? '',
            ]);

            foreach ($itensParsed as $item) {
                $item['venda_id'] = $vendaId;
                $this->itemModel->create($item);
                $this->produtoModel->atualizarEstoque($item['produto_id'], $item['quantidade']);
            }

            $this->caixaModel->create([
                'empresa_id'        => $empresaId,
                'usuario_id'        => $usuarioId,
                'tipo'              => 'entrada',
                'categoria'         => 'venda',
                'descricao'         => "Venda #{$vendaId}",
                'valor'             => $valorTotal,
                'data_movimentacao' => date('Y-m-d H:i:s'),
                'referencia_id'     => $vendaId,
                'referencia_tipo'   => 'venda',
            ]);

            $pdo->commit();
            return (int) $vendaId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
