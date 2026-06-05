<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Vendas</h4>
    <a href="/vendas/nova" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nova Venda
    </a>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/vendas" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Data Início</label>
                <input type="date" name="data_inicio" class="form-control" value="<?= $filtros['data_inicio'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Data Fim</label>
                <input type="date" name="data_fim" class="form-control" value="<?= $filtros['data_fim'] ?? '' ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    <option value="concluida" <?= ($filtros['status'] ?? '') === 'concluida' ? 'selected' : '' ?>>Concluída</option>
                    <option value="cancelada" <?= ($filtros['status'] ?? '') === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Pagamento</label>
                <select name="forma_pagamento" class="form-select">
                    <option value="">Todos</option>
                    <option value="dinheiro">Dinheiro</option>
                    <option value="pix">PIX</option>
                    <option value="credito">Crédito</option>
                    <option value="debito">Débito</option>
                    <option value="boleto">Boleto</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button>
            </div>
            <div class="col-md-2">
                <a href="/vendas" class="btn btn-outline-secondary w-100">Limpar</a>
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
                        <th>#</th>
                        <th>Data</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Pagamento</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendas as $v): ?>
                        <tr>
                            <td>#<?= $v['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['data_venda'])) ?></td>
                            <td><?= htmlspecialchars($v['cliente_nome'] ?? 'Consumidor Final') ?></td>
                            <td><?= htmlspecialchars($v['vendedor'] ?? '—') ?></td>
                            <td><?= ucfirst($v['forma_pagamento']) ?></td>
                            <td class="text-end fw-semibold">R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></td>
                            <td class="text-center">
                                <span class="badge bg-<?= $v['status'] === 'concluida' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($v['status']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="/vendas/<?= $v['id'] ?>" class="btn btn-sm btn-outline-info me-1" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ($v['status'] === 'concluida'): ?>
                                    <form action="/vendas/<?= $v['id'] ?>/cancelar" method="POST" class="d-inline"
                                        onsubmit="return confirm('Cancelar esta venda?')">
                                        <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                        <button class="btn btn-sm btn-outline-danger" title="Cancelar">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($vendas)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-cart-x fs-3 d-block mb-2"></i>Nenhuma venda encontrada.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-muted small d-flex justify-content-between">
        <span>Total: <strong><?= count($vendas) ?></strong> venda(s)</span>
        <span>Total R$: <strong><?= number_format(array_sum(array_column($vendas, 'valor_total')), 2, ',', '.') ?></strong></span>
    </div>
</div>