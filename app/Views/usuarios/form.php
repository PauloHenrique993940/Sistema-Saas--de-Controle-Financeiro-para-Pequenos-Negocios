<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-person-gear me-2 text-primary"></i>
        <?= $usuario ? 'Editar Usuário' : 'Novo Usuário' ?>
    </h4>
    <a href="/usuarios" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= $usuario ? "/usuarios/{$usuario['id']}" : '/usuarios' ?>" method="POST">
            <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" required
                        value="<?= htmlspecialchars($usuario['nome'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">E-mail <?= !$usuario ? '<span class="text-danger">*</span>' : '' ?></label>
                    <input type="email" name="email" class="form-control" <?= !$usuario ? 'required' : 'readonly' ?>
                        value="<?= htmlspecialchars($usuario['email'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Perfil</label>
                    <select name="perfil" class="form-select">
                        <option value="operador" <?= ($usuario['perfil'] ?? '') === 'operador' ? 'selected' : '' ?>>Operador</option>
                        <option value="gerente" <?= ($usuario['perfil'] ?? '') === 'gerente'  ? 'selected' : '' ?>>Gerente</option>
                        <option value="admin" <?= ($usuario['perfil'] ?? '') === 'admin'    ? 'selected' : '' ?>>Administrador</option>
                    </select>
                </div>
                <?php if ($usuario): ?>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="ativo" class="form-select">
                            <option value="1" <?= $usuario['ativo'] ? 'selected' : '' ?>>Ativo</option>
                            <option value="0" <?= !$usuario['ativo'] ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="col-md-<?= $usuario ? '4' : '8' ?>">
                    <label class="form-label">Senha <?= !$usuario ? '<span class="text-danger">*</span>' : '(deixe em branco para manter)' ?></label>
                    <input type="password" name="senha" class="form-control" <?= !$usuario ? 'required' : '' ?>
                        placeholder="Mínimo 8 caracteres" minlength="8">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>
                        <?= $usuario ? 'Salvar' : 'Criar Usuário' ?>
                    </button>
                    <a href="/usuarios" class="btn btn-outline-secondary ms-2">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>