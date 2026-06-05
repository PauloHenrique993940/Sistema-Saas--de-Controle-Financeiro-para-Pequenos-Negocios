<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-circle me-2 text-primary"></i>Meu Perfil</h4>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="/perfil" method="POST">
                    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

                    <div class="mb-3 text-center mb-4">
                        <div class="avatar-circle mx-auto mb-2">
                            <?= strtoupper(substr($usuario['nome'], 0, 2)) ?>
                        </div>
                        <div class="text-muted small"><?= htmlspecialchars($usuario['email']) ?></div>
                        <span class="badge bg-<?= $usuario['perfil'] === 'admin' ? 'danger' : ($usuario['perfil'] === 'gerente' ? 'warning text-dark' : 'secondary') ?> mt-1">
                            <?= ucfirst($usuario['perfil']) ?>
                        </span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" required
                            value="<?= htmlspecialchars($usuario['nome']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nova Senha</label>
                        <input type="password" name="senha" class="form-control"
                            placeholder="Deixe em branco para manter a atual" minlength="8">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i>Salvar Alterações
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>