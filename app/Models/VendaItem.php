<?php

namespace App\Models;

use App\Core\Model;

class VendaItem extends Model
{
    protected string $table = 'venda_itens';
    protected array $fillable = [
        'venda_id',
        'produto_id',
        'quantidade',
        'preco_unitario',
        'subtotal',
    ];

    public function findByVenda(int $vendaId): array
    {
        return $this->rawQuery(
            "SELECT vi.*, p.nome AS produto_nome, p.codigo AS produto_codigo
             FROM venda_itens vi
             JOIN produtos p ON vi.produto_id = p.id
             WHERE vi.venda_id = ?",
            [$vendaId]
        );
    }

    public function deleteByVenda(int $vendaId): int
    {
        return $this->rawExecute("DELETE FROM venda_itens WHERE venda_id = ?", [$vendaId]);
    }
}
