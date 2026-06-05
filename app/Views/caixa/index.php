<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-2 text-primary"></i>Fluxo de Caixa</h4>
    <a href="/caixa/nova" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Nova Movimentação
    </a>
</div>

<!-- Filtros -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/caixa" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Data Início</label>
                <input type="date" name="data_inicio" class="form-control" value="<?= $filtros['data_inicio'] ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Data Fim</label>
                <input type="date" name="data_fim" class="form-control" value="<?= $filtros['data_fim'] ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Tipo</label>
                <select name="tipo" class="form-select">
                    <option value="">Todos</option>
                    <option value="entrada" <?= $filtros['tipo'] === 'entrada' ? 'selected' : '' ?>>Entrada</option>
                    <option value="saida" <?= $filtros['tipo'] === 'saida' ? 'selected' : '' ?>>Saída</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Categoria</label>
                <input type="text" name="categoria" class="form-control" value="<?= htmlspecialchars($filtros['categoria'] ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filtrar</button>
            </div>
            <div class="col-md-2">
                <a href="/caixa" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </form>
    </div>
</div>

<!-- Resumo -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-arrow-down-circle fs-2"></i>
                <div>
                    <p class="mb-0 small opacity-75">Total Entradas</p>
                    <h5 class="mb-0">R$ <?= number_format($totalEntradas, 2, ',', '.') ?></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-arrow-up-circle fs-2"></i>
                <div>
                    <p class="mb-0 small opacity-75">Total Saídas</p>
                    <h5 class="mb-0">R$ <?= number_format($totalSaidas, 2, ',', '.') ?></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm <?= $saldo >= 0 ? 'bg-primary' : 'bg-warning' ?> text-white">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-bank fs-2"></i>
                <div>
                    <p class="mb-0 small opacity-75">Saldo</p>
                    <h5 class="mb-0">R$ <?= number_format($saldo, 2, ',', '.') ?></h5>
                </div>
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
                        <th>Usuário</th>
                        <th class="text-end">Valor</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movimentacoes as $m): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($m['data_movimentacao'])) ?></td>
                            <td>
                                <span class="badge bg-<?= $m['tipo'] === 'entrada' ? 'success' : 'danger' ?>">
                                    <?= ucfirst($m['tipo']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($m['categoria'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($m['descricao']) ?></td>
                            <td><?= htmlspecialchars($m['usuario_nome'] ?? '—') ?></td>
                            <td class="text-end fw-semibold <?= $m['tipo'] === 'entrada' ? 'text-success' : 'text-danger' ?>">
                                <?= $m['tipo'] === 'entrada' ? '+' : '-' ?> R$ <?= number_format($m['valor'], 2, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <a href="/caixa/<?= $m['id'] ?>/editar" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="/caixa/<?= $m['id'] ?>/excluir" method="POST" class="d-inline"
                                    onsubmit="return confirm('Excluir movimentação?')">
                                    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($movimentacoes)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-cash-stack fs-3 d-block mb-2"></i>Nenhuma movimentação encontrada.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>