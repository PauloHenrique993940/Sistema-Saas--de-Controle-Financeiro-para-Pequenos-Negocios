<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Produtos</h4>
    <a href="/produtos/novo" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Novo Produto
    </a>
</div>

<!-- Alerta de Estoque -->
<?php if (!empty($alertas)): ?>
    <div class="alert alert-warning border-0 shadow-sm mb-3">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong><?= count($alertas) ?> produto(s)</strong> com estoque abaixo do mínimo!
    </div>
<?php endif; ?>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/produtos" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Buscar</label>
                <input type="text" name="busca" class="form-control" placeholder="Nome ou código..."
                    value="<?= htmlspecialchars($busca ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Categoria</label>
                <select name="categoria" class="form-select">
                    <option value="">Todas</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['categoria']) ?>"
                            <?= $categoria === $cat['categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['categoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Filtrar</button>
            </div>
            <div class="col-md-2">
                <a href="/produtos" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabela -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th class="text-end">Custo</th>
                        <th class="text-end">Venda</th>
                        <th class="text-center">Estoque</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $p): ?>
                        <?php $baixo = $p['estoque_atual'] <= $p['estoque_minimo']; ?>
                        <tr class="<?= $baixo ? 'table-warning' : '' ?>">
                            <td><code><?= htmlspecialchars($p['codigo'] ?? '—') ?></code></td>
                            <td>
                                <?= htmlspecialchars($p['nome']) ?>
                                <?php if ($baixo): ?>
                                    <span class="badge bg-warning text-dark ms-1" title="Estoque baixo"><i class="bi bi-exclamation-triangle"></i></span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($p['categoria'] ?? '—') ?></td>
                            <td class="text-end">R$ <?= number_format($p['preco_custo'] ?? 0, 2, ',', '.') ?></td>
                            <td class="text-end">R$ <?= number_format($p['preco_venda'], 2, ',', '.') ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $baixo ? 'danger' : 'success' ?>">
                                    <?= $p['estoque_atual'] ?> / <?= $p['estoque_minimo'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/produtos/<?= $p['id'] ?>/editar" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="/produtos/<?= $p['id'] ?>/excluir" method="POST" class="d-inline"
                                    onsubmit="return confirm('Excluir este produto?')">
                                    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($produtos)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-box-seam fs-3 d-block mb-2"></i>Nenhum produto encontrado.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-muted small">Total: <strong><?= count($produtos) ?></strong> produto(s)</div>
</div>