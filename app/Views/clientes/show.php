<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-person-circle me-2 text-primary"></i>
        <?= htmlspecialchars($cliente['nome']) ?>
    </h4>
    <div>
        <a href="/clientes/<?= $cliente['id'] ?>/editar" class="btn btn-warning btn-sm me-2">
            <i class="bi bi-pencil me-1"></i>Editar
        </a>
        <a href="/clientes" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Voltar
        </a>
    </div>
</div>

<div class="row g-3">
    <!-- Dados do Cliente -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informações</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5 text-muted">CPF/CNPJ</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($cliente['cpf_cnpj'] ?? '—') ?></dd>

                    <dt class="col-sm-5 text-muted">E-mail</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($cliente['email'] ?? '—') ?></dd>

                    <dt class="col-sm-5 text-muted">Telefone</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($cliente['telefone'] ?? '—') ?></dd>

                    <dt class="col-sm-5 text-muted">Endereço</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars($cliente['endereco'] ?? '—') ?></dd>

                    <dt class="col-sm-5 text-muted">Cidade</dt>
                    <dd class="col-sm-7"><?= htmlspecialchars(($cliente['cidade'] ?? '') . ($cliente['estado'] ? '/' . $cliente['estado'] : '')) ?></dd>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Total gasto</p>
                <h4 class="text-success">R$ <?= number_format($totalGasto, 2, ',', '.') ?></h4>
                <p class="text-muted small mb-0"><?= count($historico) ?> compra(s)</p>
            </div>
        </div>
    </div>

    <!-- Histórico de Compras -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Histórico de Compras</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Data</th>
                                <th>Pagamento</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historico as $venda): ?>
                                <tr>
                                    <td><a href="/vendas/<?= $venda['id'] ?>">#<?= $venda['id'] ?></a></td>
                                    <td><?= date('d/m/Y', strtotime($venda['data_venda'])) ?></td>
                                    <td><?= ucfirst($venda['forma_pagamento']) ?></td>
                                    <td class="text-end">R$ <?= number_format($venda['valor_total'], 2, ',', '.') ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $venda['status'] === 'concluida' ? 'success' : 'danger' ?>">
                                            <?= ucfirst($venda['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($historico)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Nenhuma compra registrada.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>