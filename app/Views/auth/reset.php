<h4 class="text-center mb-4">Redefinir Senha</h4>

<form action="/redefinir-senha" method="POST">
    <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(32))), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

    <div class="mb-3">
        <label class="form-label">Nova Senha</label>
        <input type="password" name="senha" class="form-control" required minlength="8" placeholder="Mínimo 8 caracteres">
    </div>

    <div class="mb-4">
        <label class="form-label">Confirmar Nova Senha</label>
        <input type="password" name="senha_confirmacao" class="form-control" required placeholder="Repita a senha">
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">
        <i class="bi bi-check-circle me-2"></i>Redefinir Senha
    </button>
</form>