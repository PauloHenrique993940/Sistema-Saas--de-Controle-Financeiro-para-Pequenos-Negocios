<?php

namespace App\Models;

use App\Core\Model;

class Cliente extends Model
{
    protected string $table = 'clientes';
    protected array $fillable = [
        'empresa_id',
        'nome',
        'cpf_cnpj',
        'email',
        'telefone',
        'endereco',
        'cidade',
        'estado',
        'ativo',
    ];

    public function findByEmpresa(int $empresaId, string $busca = ''): array
    {
        if ($busca) {
            return $this->rawQuery(
                "SELECT * FROM clientes
                 WHERE empresa_id = ? AND ativo = TRUE
                   AND (nome LIKE ? OR cpf_cnpj LIKE ? OR email LIKE ?)
                 ORDER BY nome ASC",
                [$empresaId, "%{$busca}%", "%{$busca}%", "%{$busca}%"]
            );
        }

        return $this->findAll(['empresa_id' => $empresaId, 'ativo' => true], 'nome ASC');
    }

    public function historicoCompras(int $clienteId, int $empresaId): array
    {
        return $this->rawQuery(
            "SELECT v.id, v.data_venda, v.valor_total, v.status, v.forma_pagamento
             FROM vendas v
             WHERE v.cliente_id = ? AND v.empresa_id = ?
             ORDER BY v.data_venda DESC",
            [$clienteId, $empresaId]
        );
    }

    public function totalGasto(int $clienteId): float
    {
        $row = $this->rawQueryOne(
            "SELECT COALESCE(SUM(valor_total),0) AS total FROM vendas WHERE cliente_id = ? AND status = 'concluida'",
            [$clienteId]
        );
        return (float) ($row['total'] ?? 0);
    }
}
