<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-2 text-success"></i>Relatório de Caixa</h4>
    <a href="/relatorios/caixa/pdf?data_inicio=<?= $dataInicio ?>&data_fim=<?= $dataFim ?>"
        class="btn btn-danger btn-sm" target="_blank">
        <i class="bi bi-file-pdf me-1"></i>PDF
    </a>
</div>

<!-- Filtro -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/relatorios/caixa" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Data Início</label>
                <input type="date" name="data_inicio" class="form-control" value="<?= $dataInicio ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Data Fim</label>
                <input type="date" name="data_fim" class="form-control" value="<?= $dataFim ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Gerar</button>
            </div>
        </form>
    </div>
</div>

<!-- Resumo -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <p class="mb-0 small opacity-75">Entradas</p>
                <h4>R$ <?= number_format($totalEntradas, 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body">
                <p class="mb-0 small opacity-75">Saídas</p>
                <h4>R$ <?= number_format($totalSaidas, 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm <?= $saldo >= 0 ? 'bg-primary' : 'bg-warning' ?> text-white">
            <div class="card-body">
                <p class="mb-0 small opacity-75">Saldo</p>
                <h4>R$ <?= number_format($saldo, 2, ',', '.') ?></h4>
            </div>
        </div>
    </div>
</div>

<!-- Tabela -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Categoria</th>
                        <th>Descrição</th>
                        <th class="text-end">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movimentacoes as $m): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($m['data_movimentacao'])) ?></td>
                            <td><span class="badge bg-<?= $m['tipo'] === 'entrada' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($m['tipo']) ?></span></td>
                            <td><?= htmlspecialchars($m['categoria'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($m['descricao']) ?></td>
                            <td class="text-end <?= $m['tipo'] === 'entrada' ? 'text-success' : 'text-danger' ?>">
                                <?= $m['tipo'] === 'entrada' ? '+' : '-' ?> R$ <?= number_format($m['valor'], 2, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>