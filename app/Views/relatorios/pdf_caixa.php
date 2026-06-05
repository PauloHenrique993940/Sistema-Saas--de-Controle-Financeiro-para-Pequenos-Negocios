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
            color: #198754;
            font-size: 18px;
            margin-bottom: 4px;
        }

        p.sub {
            text-align: center;
            color: #666;
            margin-top: 0;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            margin: 16px 0;
        }

        .summary div {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 8px 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th {
            background: #198754;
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

        .entrada {
            color: #198754;
            font-weight: bold;
        }

        .saida {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Relatório de Fluxo de Caixa</h1>
    <p class="sub">Período: <?= date('d/m/Y', strtotime($dataInicio)) ?> a <?= date('d/m/Y', strtotime($dataFim)) ?></p>

    <table>
        <tr>
            <td><strong>Total Entradas:</strong> R$ <?= number_format($totalEntradas, 2, ',', '.') ?></td>
            <td><strong>Total Saídas:</strong> R$ <?= number_format($totalSaidas, 2, ',', '.') ?></td>
            <td><strong>Saldo:</strong> R$ <?= number_format($totalEntradas - $totalSaidas, 2, ',', '.') ?></td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Tipo</th>
                <th>Categoria</th>
                <th>Descrição</th>
                <th style="text-align:right">Valor</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movimentacoes as $m): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($m['data_movimentacao'])) ?></td>
                    <td class="<?= $m['tipo'] ?>"><?= ucfirst($m['tipo']) ?></td>
                    <td><?= htmlspecialchars($m['categoria'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($m['descricao']) ?></td>
                    <td style="text-align:right" class="<?= $m['tipo'] ?>">
                        <?= $m['tipo'] === 'entrada' ? '+' : '-' ?> R$ <?= number_format($m['valor'], 2, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>