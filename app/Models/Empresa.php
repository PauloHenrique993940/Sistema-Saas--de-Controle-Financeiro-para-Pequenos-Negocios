<?php

namespace App\Models;

use App\Core\Model;

class Empresa extends Model
{
    protected string $table = 'empresas';
    protected array $fillable = [
        'nome',
        'cnpj',
        'email',
        'telefone',
        'endereco',
        'cidade',
        'estado',
        'plano',
        'ativo',
        'logo',
    ];
}
