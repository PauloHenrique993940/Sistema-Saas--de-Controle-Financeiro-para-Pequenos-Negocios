<?php

namespace App\Models;

use App\Core\Model;

class Produto extends Model
{
    protected string $table = 'produtos';
    protected array $fillable = [
        'empresa_id',
        'nome',
        'codigo',
        'categoria',
        'descricao',
        'preco_custo',
        'preco_venda',
        'estoque_atual',
        'estoque_minimo',
        'ativo',
    ];

    public function findByEmpresa(int $empresaId, string $busca = '', string $categoria = ''): array
    {
        $sql    = "SELECT * FROM produtos WHERE empresa_id = ? AND ativo = TRUE";
        $params = [$empresaId];

        if ($busca) {
            $sql .= " AND (nome LIKE ? OR codigo LIKE ?)";
            $params[] = "%{$busca}%";
            $params[] = "%{$busca}%";
        }

        if ($categoria) {
            $sql .= " AND categoria = ?";
            $params[] = $categoria;
        }

        $sql .= " ORDER BY nome ASC";
        return $this->rawQuery($sql, $params);
    }

    public function categorias(int $empresaId): array
    {
        return $this->rawQuery(
            "SELECT DISTINCT categoria FROM produtos WHERE empresa_id = ? AND categoria IS NOT NULL ORDER BY categoria",
            [$empresaId]
        );
    }

    public function estoqueBaixo(int $empresaId): array
    {
        return $this->rawQuery(
            "SELECT * FROM produtos WHERE empresa_id = ? AND ativo = TRUE AND estoque_atual <= estoque_minimo ORDER BY estoque_atual ASC",
            [$empresaId]
        );
    }

    public function atualizarEstoque(int $id, int $quantidade): int
    {
        return $this->rawExecute(
            "UPDATE produtos SET estoque_atual = estoque_atual - ? WHERE id = ?",
            [$quantidade, $id]
        );
    }

    public function devolverEstoque(int $id, int $quantidade): int
    {
        return $this->rawExecute(
            "UPDATE produtos SET estoque_atual = estoque_atual + ? WHERE id = ?",
            [$quantidade, $id]
        );
    }
}
