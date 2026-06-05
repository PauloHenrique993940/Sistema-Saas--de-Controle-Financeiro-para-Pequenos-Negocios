<?php

namespace App\Models;

use App\Core\Model;

class Caixa extends Model
{
    protected string $table = 'caixa_movimentacoes';
    protected array $fillable = [
        'empresa_id',
        'usuario_id',
        'tipo',
        'categoria',
        'descricao',
        'valor',
        'data_movimentacao',
        'referencia_id',
        'referencia_tipo',
    ];

    public function findByEmpresa(int $empresaId, array $filtros = []): array
    {
        $sql    = "SELECT cm.*, u.nome AS usuario_nome
                   FROM caixa_movimentacoes cm
                   LEFT JOIN usuarios u ON cm.usuario_id = u.id
                   WHERE cm.empresa_id = ?";
        $params = [$empresaId];

        if (!empty($filtros['data_inicio'])) {
            $sql .= " AND DATE(cm.data_movimentacao) >= ?";
            $params[] = $filtros['data_inicio'];
        }

        if (!empty($filtros['data_fim'])) {
            $sql .= " AND DATE(cm.data_movimentacao) <= ?";
            $params[] = $filtros['data_fim'];
        }

        if (!empty($filtros['tipo'])) {
            $sql .= " AND cm.tipo = ?";
            $params[] = $filtros['tipo'];
        }

        if (!empty($filtros['categoria'])) {
            $sql .= " AND cm.categoria = ?";
            $params[] = $filtros['categoria'];
        }

        $sql .= " ORDER BY cm.data_movimentacao DESC";
        return $this->rawQuery($sql, $params);
    }

    public function totalEntradas(int $empresaId, string $dataInicio, string $dataFim): float
    {
        $row = $this->rawQueryOne(
            "SELECT COALESCE(SUM(valor),0) AS total FROM caixa_movimentacoes
             WHERE empresa_id = ? AND tipo = 'entrada'
               AND DATE(data_movimentacao) BETWEEN ? AND ?",
            [$empresaId, $dataInicio, $dataFim]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function totalSaidas(int $empresaId, string $dataInicio, string $dataFim): float
    {
        $row = $this->rawQueryOne(
            "SELECT COALESCE(SUM(valor),0) AS total FROM caixa_movimentacoes
             WHERE empresa_id = ? AND tipo = 'saida'
               AND DATE(data_movimentacao) BETWEEN ? AND ?",
            [$empresaId, $dataInicio, $dataFim]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function saldoPeriodo(int $empresaId, string $dataInicio, string $dataFim): float
    {
        return $this->totalEntradas($empresaId, $dataInicio, $dataFim)
            - $this->totalSaidas($empresaId, $dataInicio, $dataFim);
    }

    public function fluxoMensal(int $empresaId, int $ano): array
    {
        return $this->rawQuery(
            "SELECT EXTRACT(MONTH FROM data_movimentacao) AS mes, tipo, COALESCE(SUM(valor),0) AS total
             FROM caixa_movimentacoes
                         WHERE empresa_id = ?
                             AND EXTRACT(YEAR FROM data_movimentacao) = ?
                         GROUP BY EXTRACT(MONTH FROM data_movimentacao), tipo
             ORDER BY mes ASC",
            [$empresaId, $ano]
        );
    }

    public function despesasPorCategoria(int $empresaId, string $dataInicio, string $dataFim): array
    {
        return $this->rawQuery(
            "SELECT categoria, COALESCE(SUM(valor),0) AS total
             FROM caixa_movimentacoes
             WHERE empresa_id = ? AND tipo = 'saida'
               AND DATE(data_movimentacao) BETWEEN ? AND ?
             GROUP BY categoria
             ORDER BY total DESC",
            [$empresaId, $dataInicio, $dataFim]
        );
    }
}
