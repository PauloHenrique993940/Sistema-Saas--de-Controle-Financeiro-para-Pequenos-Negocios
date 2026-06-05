<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Venda #<?= $venda['id'] ?></h4>
    <div>
        <?php if ($venda['status'] === 'concluida'): ?>
            <form action="/vendas/<?= $venda['id'] ?>/cancelar" method="POST" class="d-inline"
                onsubmit="return confirm('Cancelar esta venda?')">
                <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                <button class="btn btn-outline-danger btn-sm me-2"><i class="bi bi-x-circle me-1"></i>Cancelar</button>
            </form>
        <?php endif; ?>
        <a href="/vendas" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
    </div>
</div>

<div class="row g-3">
    <!-- Info da Venda -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0">Informações da Venda</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted">Data</dt>
                    <dd class="col-7"><?= date('d/m/Y H:i', strtotime($venda['data_venda'])) ?></dd>

                    <dt class="col-5 text-muted">Cliente</dt>
                    <dd class="col-7"><?= htmlspecialchars($venda['cliente_nome'] ?? 'Consumidor Final') ?></dd>

                    <dt class="col-5 text-muted">Vendedor</dt>
                    <dd class="col-7"><?= htmlspecialchars($venda['vendedor'] ?? '—') ?></dd>

                    <dt class="col-5 text-muted">Pagamento</dt>
                    <dd class="col-7"><?= ucfirst($venda['forma_pagamento']) ?></dd>

                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7">
                        <span class="badge bg-<?= $venda['status'] === 'concluida' ? 'success' : 'danger' ?>">
                            <?= ucfirst($venda['status']) ?>
                        </span>
                    </dd>

                    <?php if ($venda['observacao']): ?>
                        <dt class="col-5 text-muted">Observação</dt>
                        <dd class="col-7"><?= htmlspecialchars($venda['observacao']) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span>R$ <?= number_format($venda['valor_subtotal'], 2, ',', '.') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2 text-danger">
                    <span>Desconto</span>
                    <span>- R$ <?= number_format($venda['desconto'], 2, ',', '.') ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span class="text-success">R$ <?= number_format($venda['valor_total'], 2, ',', '.') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Itens da Venda -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0"><i class="bi bi-list-ul me-2"></i>Itens da Venda</h6>
            </div>
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produto</th>
                            <th class="text-center">Qtd</th>
                            <th class="text-end">Unit.</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $item): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($item['produto_nome']) ?>
                                    <br><small class="text-muted"><?= htmlspecialchars($item['produto_codigo'] ?? '') ?></small>
                                </td>
                                <td class="text-center"><?= $item['quantidade'] ?></td>
                                <td class="text-end">R$ <?= number_format($item['preco_unitario'], 2, ',', '.') ?></td>
                                <td class="text-end fw-semibold">R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>