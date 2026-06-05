<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cart3 me-2 text-primary"></i>Relatório de Vendas</h4>
    <div>
        <a href="/relatorios/vendas/pdf?data_inicio=<?= $dataInicio ?>&data_fim=<?= $dataFim ?>"
            class="btn btn-danger btn-sm me-1" target="_blank">
            <i class="bi bi-file-pdf me-1"></i>PDF
        </a>
        <a href="/relatorios/vendas/excel?data_inicio=<?= $dataInicio ?>&data_fim=<?= $dataFim ?>"
            class="btn btn-success btn-sm">
            <i class="bi bi-file-excel me-1"></i>Excel
        </a>
    </div>
</div>

<!-- Filtro -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/relatorios/vendas" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Data Início</label>
                <input type="date" name="data_inicio" class="form-control" value="<?= $dataInicio ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Data Fim</label>
                <input type="date" name="data_fim" class="form-control" value="<?= $dataFim ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Gerar</button>
            </div>
            <div class="col-md-2">
                <a href="/relatorios/vendas" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </form>
    </div>
</div>

<!-- Resumo -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <p class="mb-0 small opacity-75">Total de Vendas</p>
                <h4>R$ <?= number_format($totalVendas, 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <p class="mb-0 small opacity-75">Quantidade de Vendas</p>
                <h4><?= count($vendas) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <p class="mb-0 small opacity-75">Ticket Médio</p>
                <h4>R$ <?= number_format(count($vendas) > 0 ? $totalVendas / count($vendas) : 0, 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabelas -->
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">Vendas do Período</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Data</th>
                                <th>Cliente</th>
                                <th>Pagamento</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vendas as $v): ?>
                                <tr>
                                    <td><a href="/vendas/<?= $v['id'] ?>">#<?= $v['id'] ?></a></td>
                                    <td><?= date('d/m/Y', strtotime($v['data_venda'])) ?></td>
                                    <td><?= htmlspecialchars($v['cliente_nome'] ?? 'Consumidor Final') ?></td>
                                    <td><?= ucfirst($v['forma_pagamento']) ?></td>
                                    <td class="text-end">R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $v['status'] === 'concluida' ? 'success' : 'danger' ?>">
                                            <?= ucfirst($v['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">Produtos Mais Vendidos</div>
            <div class="card-body p-0">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produto</th>
                            <th class="text-end">Qtd</th>
                            <th class="text-end">Receita</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topProdutos as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['nome']) ?></td>
                                <td class="text-end"><?= $p['total_vendido'] ?></td>
                                <td class="text-end">R$ <?= number_format($p['receita'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>