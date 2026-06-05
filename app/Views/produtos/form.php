<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-box-seam me-2 text-primary"></i>
        <?= $produto ? 'Editar Produto' : 'Novo Produto' ?>
    </h4>
    <a href="/produtos" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="<?= $produto ? "/produtos/{$produto['id']}" : '/produtos' ?>" method="POST">
            <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Nome <span class="text-danger">*</span></label>
                    <input type="text" name="nome" class="form-control" required
                        value="<?= htmlspecialchars($produto['nome'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control"
                        value="<?= htmlspecialchars($produto['codigo'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Categoria</label>
                    <input type="text" name="categoria" class="form-control" list="cats"
                        value="<?= htmlspecialchars($produto['categoria'] ?? '') ?>">
                    <datalist id="cats">
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= htmlspecialchars($c['categoria']) ?>">
                            <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Descrição</label>
                    <input type="text" name="descricao" class="form-control"
                        value="<?= htmlspecialchars($produto['descricao'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Preço de Custo</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" name="preco_custo" class="form-control" step="0.01" min="0"
                            value="<?= number_format($produto['preco_custo'] ?? 0, 2, '.', '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Preço de Venda <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="number" name="preco_venda" class="form-control" step="0.01" min="0" required
                            value="<?= number_format($produto['preco_venda'] ?? 0, 2, '.', '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estoque Atual</label>
                    <input type="number" name="estoque_atual" class="form-control" min="0"
                        value="<?= $produto['estoque_atual'] ?? 0 ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estoque Mínimo</label>
                    <input type="number" name="estoque_minimo" class="form-control" min="0"
                        value="<?= $produto['estoque_minimo'] ?? 0 ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>
                        <?= $produto ? 'Salvar Alterações' : 'Cadastrar Produto' ?>
                    </button>
                    <a href="/produtos" class="btn btn-outline-secondary ms-2">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>