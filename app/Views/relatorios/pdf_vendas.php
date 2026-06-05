<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #0d6efd;
            font-size: 18px;
            margin-bottom: 4px;
        }

        p.sub {
            text-align: center;
            color: #666;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th {
            background: #0d6efd;
            color: white;
            padding: 6px 8px;
            text-align: left;
        }

        td {
            padding: 5px 8px;
            border-bottom: 1px solid #eee;
        }

        tr:nth-child(even) td {
            background: #f8f9fa;
        }

        .total {
            text-align: right;
            font-weight: bold;
            font-size: 14px;
            margin-top: 12px;
        }
    </style>
</head>

<body>
    <h1>Relatório de Vendas</h1>
    <p class="sub">Período: <?= date('d/m/Y', strtotime($dataInicio)) ?> a <?= date('d/m/Y', strtotime($dataFim)) ?></p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Data</th>
                <th>Cliente</th>
                <th>Pagamento</th>
                <th style="text-align:right">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vendas as $v): ?>
                <tr>
                    <td><?= $v['id'] ?></td>
                    <td><?= date('d/m/Y', strtotime($v['data_venda'])) ?></td>
                    <td><?= htmlspecialchars($v['cliente_nome'] ?? 'Consumidor Final') ?></td>
                    <td><?= ucfirst($v['forma_pagamento']) ?></td>
                    <td style="text-align:right">R$ <?= number_format($v['valor_total'], 2, ',', '.') ?></td>
                    <td><?= ucfirst($v['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="total">Total Geral: R$ <?= number_format($totalVendas, 2, ',', '.') ?></p>
</body>

</html>