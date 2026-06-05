<h4 class="text-center mb-4">Entrar na sua conta</h4>

<form action="/login" method="POST">
    <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(32))), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-3">
        <label class="form-label">E-mail</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required autofocus>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Senha</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
            <button class="btn btn-outline-secondary" type="button" onclick="toggleSenha(this)">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="/recuperar-senha" class="text-decoration-none small">Esqueci minha senha</a>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">
        <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
    </button>
</form>

<hr>
<p class="text-center mb-0 small">
    Não tem conta? <a href="/registro">Criar conta grátis</a>
</p>

<script>
    function toggleSenha(btn) {
        const input = btn.previousElementSibling;
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>