<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-cash-stack me-2 text-primary"></i>
        <?= $movimentacao ? 'Editar Movimentação' : 'Nova Movimentação' ?>
    </h4>
    <a href="/caixa" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= $movimentacao ? "/caixa/{$movimentacao['id']}" : '/caixa' ?>" method="POST">
            <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tipo <span class="text-danger">*</span></label>
                    <select name="tipo" class="form-select" required>
                        <option value="">Selecione...</option>
                        <option value="entrada" <?= ($movimentacao['tipo'] ?? '') === 'entrada' ? 'selected' : '' ?>>Entrada</option>
                        <option value="saida" <?= ($movimentacao['tipo'] ?? '') === 'saida'   ? 'selected' : '' ?>>Saída</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Categoria</label>
                    <input type="text" name="categoria" class="form-control" list="categoriasList"
                        value="<?= htmlspecialchars($movimentacao['categoria'] ?? '') ?>"
                        placeholder="Ex: Fornecedor, Salário...">
                    <datalist id="categoriasList">
                        <option value="Venda">
                        <option value="Fornecedor">
                        <option value="Salário">
                        <option value="Aluguel">
                        <option value="Impostos">
                        <option value="Estorno">
                        <option value="Despesas Diversas">
                        <option value="Receita Extra">
                    </datalist>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Valor (R$) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" name="valor" class="form-control" step="0.01" min="0.01" required
                            value="<?= number_format($movimentacao['valor'] ?? 0, 2, '.', '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Data <span class="text-danger">*</span></label>
                    <input type="date" name="data_movimentacao" class="form-control" required
                        value="<?= substr($movimentacao['data_movimentacao'] ?? date('Y-m-d'), 0, 10) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Descrição <span class="text-danger">*</span></label>
                    <input type="text" name="descricao" class="form-control" required
                        value="<?= htmlspecialchars($movimentacao['descricao'] ?? '') ?>"
                        placeholder="Descreva a movimentação...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>
                        <?= $movimentacao ? 'Salvar Alterações' : 'Registrar Movimentação' ?>
                    </button>
                    <a href="/caixa" class="btn btn-outline-secondary ms-2">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>