<?php

namespace App\Models;

use App\Core\Model;

class Venda extends Model
{
    protected string $table = 'vendas';
    protected array $fillable = [
        'empresa_id',
        'cliente_id',
        'usuario_id',
        'data_venda',
        'valor_subtotal',
        'desconto',
        'valor_total',
        'forma_pagamento',
        'status',
        'observacao',
    ];

    public function findByEmpresa(int $empresaId, array $filtros = []): array
    {
        $sql    = "SELECT v.*, c.nome AS cliente_nome, u.nome AS vendedor
                   FROM vendas v
                   LEFT JOIN clientes c ON v.cliente_id = c.id
                   LEFT JOIN usuarios u ON v.usuario_id = u.id
                   WHERE v.empresa_id = ?";
        $params = [$empresaId];

        if (!empty($filtros['data_inicio'])) {
            $sql .= " AND DATE(v.data_venda) >= ?";
            $params[] = $filtros['data_inicio'];
        }

        if (!empty($filtros['data_fim'])) {
            $sql .= " AND DATE(v.data_venda) <= ?";
            $params[] = $filtros['data_fim'];
        }

        if (!empty($filtros['status'])) {
            $sql .= " AND v.status = ?";
            $params[] = $filtros['status'];
        }

        if (!empty($filtros['forma_pagamento'])) {
            $sql .= " AND v.forma_pagamento = ?";
            $params[] = $filtros['forma_pagamento'];
        }

        $sql .= " ORDER BY v.data_venda DESC";
        return $this->rawQuery($sql, $params);
    }

    public function findByIdCompleto(int $id, int $empresaId): array|false
    {
        return $this->rawQueryOne(
            "SELECT v.*, c.nome AS cliente_nome, c.cpf_cnpj, c.email AS cliente_email,
                    u.nome AS vendedor
             FROM vendas v
             LEFT JOIN clientes c ON v.cliente_id = c.id
             LEFT JOIN usuarios u ON v.usuario_id = u.id
             WHERE v.id = ? AND v.empresa_id = ?",
            [$id, $empresaId]
        );
    }

    public function faturamentoMes(int $empresaId, int $mes, int $ano): float
    {
        $row = $this->rawQueryOne(
            "SELECT COALESCE(SUM(valor_total),0) AS total
             FROM vendas
                         WHERE empresa_id = ?
                             AND EXTRACT(MONTH FROM data_venda) = ?
                             AND EXTRACT(YEAR FROM data_venda) = ?
               AND status = 'concluida'",
            [$empresaId, $mes, $ano]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function quantidadeMes(int $empresaId, int $mes, int $ano): int
    {
        $row = $this->rawQueryOne(
            "SELECT COUNT(*) AS total FROM vendas
                         WHERE empresa_id = ?
                             AND EXTRACT(MONTH FROM data_venda) = ?
                             AND EXTRACT(YEAR FROM data_venda) = ?
               AND status = 'concluida'",
            [$empresaId, $mes, $ano]
        );
        return (int) ($row['total'] ?? 0);
    }

    public function ticketMedio(int $empresaId, int $mes, int $ano): float
    {
        $row = $this->rawQueryOne(
            "SELECT COALESCE(AVG(valor_total),0) AS media
             FROM vendas
                         WHERE empresa_id = ?
                             AND EXTRACT(MONTH FROM data_venda) = ?
                             AND EXTRACT(YEAR FROM data_venda) = ?
               AND status = 'concluida'",
            [$empresaId, $mes, $ano]
        );
        return (float) ($row['media'] ?? 0);
    }

    public function receitaMensalAno(int $empresaId, int $ano): array
    {
        return $this->rawQuery(
            "SELECT EXTRACT(MONTH FROM data_venda) AS mes, COALESCE(SUM(valor_total),0) AS total
             FROM vendas
                         WHERE empresa_id = ?
                             AND EXTRACT(YEAR FROM data_venda) = ?
                             AND status = 'concluida'
                         GROUP BY EXTRACT(MONTH FROM data_venda)
             ORDER BY mes ASC",
            [$empresaId, $ano]
        );
    }

    public function produtosMaisVendidos(int $empresaId, int $limit = 5): array
    {
        return $this->rawQuery(
            "SELECT p.nome, SUM(vi.quantidade) AS total_vendido, SUM(vi.subtotal) AS receita
             FROM venda_itens vi
             JOIN produtos p ON vi.produto_id = p.id
             JOIN vendas v ON vi.venda_id = v.id
             WHERE v.empresa_id = ? AND v.status = 'concluida'
             GROUP BY vi.produto_id, p.nome
             ORDER BY total_vendido DESC
             LIMIT {$limit}",
            [$empresaId]
        );
    }

    public function clientesMaisAtivos(int $empresaId, int $limit = 5): array
    {
        return $this->rawQuery(
            "SELECT c.nome, COUNT(v.id) AS total_compras, SUM(v.valor_total) AS total_gasto
             FROM vendas v
             JOIN clientes c ON v.cliente_id = c.id
             WHERE v.empresa_id = ? AND v.status = 'concluida'
             GROUP BY v.cliente_id, c.nome
             ORDER BY total_gasto DESC
             LIMIT {$limit}",
            [$empresaId]
        );
    }
}
