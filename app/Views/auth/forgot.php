<h4 class="text-center mb-4">Recuperar Senha</h4>
<p class="text-muted text-center small mb-4">Informe seu e-mail e enviaremos as instruções de recuperação.</p>

<form action="/recuperar-senha" method="POST">
    <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(32))), ENT_QUOTES, 'UTF-8') ?>">

    <div class="mb-4">
        <label class="form-label">E-mail</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="seu@email.com" required autofocus>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 py-2">
        <i class="bi bi-send me-2"></i>Enviar Instruções
    </button>
</form>

<hr>
<p class="text-center mb-0 small"><a href="/login">← Voltar ao login</a></p>