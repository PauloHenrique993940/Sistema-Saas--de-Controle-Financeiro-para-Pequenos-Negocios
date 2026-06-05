<h4 class="text-center mb-4">Criar Conta Gratuita</h4>

<form action="/registro" method="POST">
    <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(32))), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label class="form-label">Nome da Empresa <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-building"></i></span>
            <input type="text" name="empresa_nome" class="form-control" placeholder="Minha Empresa Ltda" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Seu Nome <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="nome" class="form-control" placeholder="João Silva" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">E-mail <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Senha <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="senha" id="senha" class="form-control" placeholder="Mínimo 8 caracteres" required minlength="8">
            <button class="btn btn-outline-secondary" type="button" onclick="toggleSenha(this)">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Confirmar Senha <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="senha_confirmacao" class="form-control" placeholder="Repita a senha" required>
        </div>
    </div>

    <button type="submit" class="btn btn-success w-100 py-2">
        <i class="bi bi-person-plus me-2"></i>Criar Conta
    </button>
</form>

<hr>
<p class="text-center mb-0 small">
    Já tem conta? <a href="/login">Fazer login</a>
</p>

<script>
    function toggleSenha(btn) {
        const input = btn.previousElementSibling;
        const icon = btn.querySelector('i');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    }
</script>