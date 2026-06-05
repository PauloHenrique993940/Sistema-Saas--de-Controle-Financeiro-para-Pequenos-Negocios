<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-people me-2 text-primary"></i>Clientes</h4>
    <a href="/clientes/novo" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Novo Cliente
    </a>
</div>

<!-- Filtro de Busca -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="/clientes" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label">Buscar</label>
                <input type="text" name="busca" class="form-control" placeholder="Nome, CPF/CNPJ ou E-mail..."
                    value="<?= htmlspecialchars($busca ?? '') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>Buscar
                </button>
            </div>
            <div class="col-md-2">
                <a href="/clientes" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabela de Clientes -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF/CNPJ</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Cidade/UF</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= $cliente['id'] ?></td>
                            <td>
                                <a href="/clientes/<?= $cliente['id'] ?>" class="text-decoration-none fw-semibold">
                                    <?= htmlspecialchars($cliente['nome']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars($cliente['cpf_cnpj'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($cliente['email'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($cliente['telefone'] ?? '—') ?></td>
                            <td><?= htmlspecialchars(($cliente['cidade'] ?? '') . ($cliente['estado'] ? '/' . $cliente['estado'] : '')) ?></td>
                            <td class="text-center">
                                <a href="/clientes/<?= $cliente['id'] ?>" class="btn btn-sm btn-outline-info me-1" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="/clientes/<?= $cliente['id'] ?>/editar" class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="/clientes/<?= $cliente['id'] ?>/excluir" method="POST" class="d-inline"
                                    onsubmit="return confirm('Excluir este cliente?')">
                                    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($clientes)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                Nenhum cliente encontrado.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-muted small">
        Total: <strong><?= count($clientes) ?></strong> cliente(s)
    </div>
</div>