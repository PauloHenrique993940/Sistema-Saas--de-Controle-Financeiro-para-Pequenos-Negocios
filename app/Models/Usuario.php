<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Usuario extends Model
{
    protected string $table = 'usuarios';
    protected array $fillable = [
        'empresa_id',
        'nome',
        'email',
        'senha',
        'perfil',
        'ativo',
        'tema',
        'token_recuperacao',
        'token_expiracao',
    ];

    public function findByEmail(string $email): array|false
    {
        return $this->findOne(['email' => $email]);
    }

    public function findByEmpresa(int $empresaId): array
    {
        return $this->findAll(['empresa_id' => $empresaId], 'nome ASC');
    }

    public function updateTema(int $id, string $tema): int
    {
        return $this->rawExecute(
            "UPDATE usuarios SET tema = ? WHERE id = ?",
            [$tema, $id]
        );
    }

    public function setRecoveryToken(int $id, string $token): int
    {
        $expiracao = date('Y-m-d H:i:s', strtotime('+2 hours'));
        return $this->rawExecute(
            "UPDATE usuarios SET token_recuperacao = ?, token_expiracao = ? WHERE id = ?",
            [$token, $expiracao, $id]
        );
    }

    public function findByToken(string $token): array|false
    {
        return $this->rawQueryOne(
            "SELECT * FROM usuarios WHERE token_recuperacao = ? AND token_expiracao > NOW()",
            [$token]
        );
    }

    public function clearToken(int $id): int
    {
        return $this->rawExecute(
            "UPDATE usuarios SET token_recuperacao = NULL, token_expiracao = NULL WHERE id = ?",
            [$id]
        );
    }
}
