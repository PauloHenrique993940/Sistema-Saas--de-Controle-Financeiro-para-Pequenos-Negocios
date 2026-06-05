<!-- Cabeçalho -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-cart-plus me-2 text-primary"></i>Nova Venda</h4>
    <a href="/vendas" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Voltar</a>
</div>

<form action="/vendas" method="POST" id="formVenda">
    <input type="hidden" name="_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">

    <div class="row g-3">
        <!-- Dados da Venda -->
        <div class="col-xl-8">
            <!-- Produtos -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h6 class="mb-0"><i class="bi bi-box-seam me-2"></i>Produtos</h6>
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-7">
                            <select id="selectProduto" class="form-select">
                                <option value="">Selecione um produto...</option>
                                <?php foreach ($produtos as $p): ?>
                                    <option value="<?= $p['id'] ?>"
                                        data-preco="<?= $p['preco_venda'] ?>"
                                        data-nome="<?= htmlspecialchars($p['nome']) ?>"
                                        data-estoque="<?= $p['estoque_atual'] ?>">
                                        <?= htmlspecialchars($p['nome']) ?> — R$ <?= number_format($p['preco_venda'], 2, ',', '.') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" id="qtdProduto" class="form-control" placeholder="Qtd" min="1" value="1">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-primary w-100" onclick="adicionarItem()">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>

                    <div id="itensContainer">
                        <table class="table table-sm align-middle" id="tabelaItens">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th class="text-center">Qtd</th>
                                    <th class="text-end">Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tbodyItens">
                                <tr id="trVazio">
                                    <td colspan="5" class="text-center text-muted py-3">Nenhum item adicionado.</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                    <td class="text-end fw-bold" id="tdSubtotal">R$ 0,00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Observação -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <label class="form-label">Observação</label>
                    <textarea name="observacao" class="form-control" rows="2" placeholder="Observações da venda..."></textarea>
                </div>
            </div>
        </div>

        <!-- Painel Lateral -->
        <div class="col-xl-4">
            <!-- Cliente -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <label class="form-label">Cliente</label>
                    <select name="cliente_id" class="form-select">
                        <option value="">Consumidor Final</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Pagamento e Totais -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <label class="form-label">Forma de Pagamento <span class="text-danger">*</span></label>
                    <select name="forma_pagamento" class="form-select mb-3" required>
                        <option value="dinheiro">Dinheiro</option>
                        <option value="pix">PIX</option>
                        <option value="credito">Cartão de Crédito</option>
                        <option value="debito">Cartão de Débito</option>
                        <option value="boleto">Boleto</option>
                    </select>

                    <label class="form-label">Desconto (R$)</label>
                    <div class="input-group mb-3">
                        <span class="input-group-text">R$</span>
                        <input type="number" name="desconto" id="desconto" class="form-control" step="0.01" min="0" value="0"
                            oninput="recalcularTotal()">
                    </div>

                    <div class="border rounded p-3 bg-light-subtle">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong id="spanSubtotal">R$ 0,00</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-danger">
                            <span>Desconto:</span>
                            <strong id="spanDesconto">- R$ 0,00</strong>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-5">
                            <span class="fw-bold">Total:</span>
                            <strong class="text-success" id="spanTotal">R$ 0,00</strong>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2 fs-5">
                <i class="bi bi-check-circle me-2"></i>Finalizar Venda
            </button>
        </div>
    </div>
</form>

<script>
    let itens = [];
    let itemIndex = 0;

    function adicionarItem() {
        const sel = document.getElementById('selectProduto');
        const qtdInput = document.getElementById('qtdProduto');
        const prodId = sel.value;
        const opt = sel.options[sel.selectedIndex];

        if (!prodId) return alert('Selecione um produto.');

        const quantidade = parseInt(qtdInput.value);
        if (quantidade <= 0) return alert('Quantidade inválida.');

        const estoque = parseInt(opt.dataset.estoque);
        if (quantidade > estoque) return alert(`Estoque insuficiente. Disponível: ${estoque}`);

        const existente = itens.find(i => i.produto_id === prodId);
        if (existente) {
            existente.quantidade += quantidade;
            existente.subtotal = existente.quantidade * existente.preco;
        } else {
            itens.push({
                idx: itemIndex++,
                produto_id: prodId,
                nome: opt.dataset.nome,
                preco: parseFloat(opt.dataset.preco),
                quantidade,
                subtotal: parseFloat(opt.dataset.preco) * quantidade,
            });
        }

        renderItens();
        sel.value = '';
        qtdInput.value = 1;
    }

    function removerItem(idx) {
        itens = itens.filter(i => i.idx !== idx);
        renderItens();
    }

    function renderItens() {
        const tbody = document.getElementById('tbodyItens');
        const trVazio = document.getElementById('trVazio');

        tbody.innerHTML = '';
        if (itens.length === 0) {
            tbody.innerHTML = '<tr id="trVazio"><td colspan="5" class="text-center text-muted py-3">Nenhum item adicionado.</td></tr>';
            recalcularTotal();
            return;
        }

        itens.forEach(item => {
            tbody.innerHTML += `
            <tr>
                <td>${escHtml(item.nome)}
                    <input type="hidden" name="itens[${item.idx}][produto_id]" value="${item.produto_id}">
                    <input type="hidden" name="itens[${item.idx}][quantidade]" value="${item.quantidade}">
                </td>
                <td class="text-center">${item.quantidade}</td>
                <td class="text-end">R$ ${fmt(item.preco)}</td>
                <td class="text-end">R$ ${fmt(item.subtotal)}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removerItem(${item.idx})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>`;
        });

        recalcularTotal();
    }

    function recalcularTotal() {
        const subtotal = itens.reduce((s, i) => s + i.subtotal, 0);
        const desconto = parseFloat(document.getElementById('desconto').value) || 0;
        const total = Math.max(0, subtotal - desconto);

        document.getElementById('tdSubtotal').textContent = `R$ ${fmt(subtotal)}`;
        document.getElementById('spanSubtotal').textContent = `R$ ${fmt(subtotal)}`;
        document.getElementById('spanDesconto').textContent = `- R$ ${fmt(desconto)}`;
        document.getElementById('spanTotal').textContent = `R$ ${fmt(total)}`;
    }

    function fmt(n) {
        return parseFloat(n).toLocaleString('pt-BR', {
            minimumFractionDigits: 2
        });
    }

    function escHtml(s) {
        return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }
</script>