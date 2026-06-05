<!-- Cabeçalho da Página -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h4>
        <small class="text-muted"><?= date('l, d \d\e F \d\e Y') ?></small>
    </div>
</div>

<!-- Cards de Indicadores -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Faturamento do Mês</p>
                        <h4 class="mb-0 text-primary">R$ <?= number_format($faturamento, 2, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary rounded-3">
                        <i class="bi bi-currency-dollar fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Lucro Líquido</p>
                        <h4 class="mb-0 <?= $lucro >= 0 ? 'text-success' : 'text-danger' ?>">
                            R$ <?= number_format($lucro, 2, ',', '.') ?>
                        </h4>
                    </div>
                    <div class="stat-icon <?= $lucro >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> rounded-3">
                        <i class="bi bi-<?= $lucro >= 0 ? 'trending-up' : 'trending-down' ?> fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Vendas no Mês</p>
                        <h4 class="mb-0 text-info"><?= $qtdVendas ?></h4>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info rounded-3">
                        <i class="bi bi-cart-check fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted small mb-1">Ticket Médio</p>
                        <h4 class="mb-0 text-warning">R$ <?= number_format($ticketMedio, 2, ',', '.') ?></h4>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning rounded-3">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gráficos -->
<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Receita Mensal (<?= date('Y') ?>)</h6>
            </div>
            <div class="card-body">
                <canvas id="chartReceita" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Despesas por Categoria</h6>
            </div>
            <div class="card-body">
                <canvas id="chartDespesas" height="280"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabelas -->
<div class="row g-3">
    <!-- Top Produtos -->
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0"><i class="bi bi-trophy me-2 text-warning"></i>Produtos Mais Vendidos</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Produto</th>
                                <th class="text-end">Qtd</th>
                                <th class="text-end">Receita</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProdutos as $i => $p): ?>
                                <tr>
                                    <td><span class="badge bg-primary"><?= $i + 1 ?></span></td>
                                    <td><?= htmlspecialchars($p['nome']) ?></td>
                                    <td class="text-end"><?= $p['total_vendido'] ?></td>
                                    <td class="text-end">R$ <?= number_format($p['receita'], 2, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($topProdutos)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Nenhuma venda registrada.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Clientes -->
    <div class="col-xl-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pb-0">
                <h6 class="mb-0"><i class="bi bi-star me-2 text-success"></i>Clientes Mais Ativos</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Cliente</th>
                                <th class="text-end">Compras</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topClientes as $i => $c): ?>
                                <tr>
                                    <td><span class="badge bg-success"><?= $i + 1 ?></span></td>
                                    <td><?= htmlspecialchars($c['nome']) ?></td>
                                    <td class="text-end"><?= $c['total_compras'] ?></td>
                                    <td class="text-end">R$ <?= number_format($c['total_gasto'], 2, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($topClientes)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Nenhum dado disponível.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerta de Estoque Baixo -->
    <?php if (!empty($estoqueBaixo)): ?>
        <div class="col-12">
            <div class="alert alert-warning border-0 shadow-sm d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill fs-4 mt-1"></i>
                <div>
                    <strong>Alerta de Estoque Baixo!</strong>
                    <div class="mt-1 d-flex flex-wrap gap-2">
                        <?php foreach ($estoqueBaixo as $p): ?>
                            <a href="/produtos" class="badge bg-warning text-dark text-decoration-none">
                                <?= htmlspecialchars($p['nome']) ?> (<?= $p['estoque_atual'] ?> un.)
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
    (function() {
        const receitaData = <?= $receitaMensal ?>;
        const despesasData = <?= $despesasCat ?>;

        const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        const receitaMensal = Array(12).fill(0);
        receitaData.forEach(r => {
            receitaMensal[r.mes - 1] = parseFloat(r.total);
        });

        new Chart(document.getElementById('chartReceita'), {
            type: 'bar',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Receita (R$)',
                    data: receitaMensal,
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        if (despesasData.length > 0) {
            new Chart(document.getElementById('chartDespesas'), {
                type: 'doughnut',
                data: {
                    labels: despesasData.map(d => d.categoria || 'Outros'),
                    datasets: [{
                        data: despesasData.map(d => parseFloat(d.total)),
                        backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#198754', '#0d6efd', '#6610f2', '#20c997', '#0dcaf0'],
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    })();
</script>