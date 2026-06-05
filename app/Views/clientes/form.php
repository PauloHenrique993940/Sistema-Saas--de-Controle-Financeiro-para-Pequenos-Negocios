<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-person<?= $cliente ? '-check' : '-plus' ?> me-2 text-primary"></i>
        <?= $cliente ? 'Editar Cliente' : 'Novo Cliente' ?>
    </h4>
    <a href="/clientes" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Voltar
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= $cliente ? "/clientes/{$cliente['id']}" : '/clientes' ?>" method="POST">
            <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" required
                        value="<?= htmlspecialchars($cliente['nome'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">CPF / CNPJ</label>
                    <input type="text" name="cpf_cnpj" class="form-control" id="cpfCnpj"
                        value="<?= htmlspecialchars($cliente['cpf_cnpj'] ?? '') ?>"
                        placeholder="000.000.000-00 ou 00.000.000/0000-00">
                </div>

                <div class="col-md-6">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($cliente['email'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control"
                        value="<?= htmlspecialchars($cliente['telefone'] ?? '') ?>"
                        placeholder="(11) 99999-9999">
                </div>

                <div class="col-12">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="endereco" class="form-control"
                        value="<?= htmlspecialchars($cliente['endereco'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Cidade</label>
                    <input type="text" name="cidade" class="form-control"
                        value="<?= htmlspecialchars($cliente['cidade'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Selecione...</option>
                        <?php
                        $estados = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
                        foreach ($estados as $uf):
                        ?>
                            <option value="<?= $uf ?>" <?= ($cliente['estado'] ?? '') === $uf ? 'selected' : '' ?>><?= $uf ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>
                        <?= $cliente ? 'Salvar Alterações' : 'Cadastrar Cliente' ?>
                    </button>
                    <a href="/clientes" class="btn btn-outline-secondary ms-2">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>