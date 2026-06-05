<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Venda;
use App\Models\Caixa;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RelatorioController extends Controller
{
    private Venda $vendaModel;
    private Caixa $caixaModel;

    public function __construct()
    {
        $this->vendaModel = new Venda();
        $this->caixaModel = new Caixa();
    }

    // GET /relatorios
    public function index(): void
    {
        $this->view('relatorios.index', ['title' => 'Relatórios']);
    }

    // GET /relatorios/vendas
    public function vendas(): void
    {
        $empresaId  = Auth::empresaId();
        $dataInicio = $this->input('data_inicio', date('Y-m-01'));
        $dataFim    = $this->input('data_fim', date('Y-m-d'));

        $vendas = $this->vendaModel->findByEmpresa($empresaId, [
            'data_inicio' => $dataInicio,
            'data_fim'    => $dataFim,
        ]);

        $totalVendas = array_sum(array_column($vendas, 'valor_total'));
        $topProdutos = $this->vendaModel->produtosMaisVendidos($empresaId, 10);

        $this->view('relatorios.vendas', [
            'title'       => 'Relatório de Vendas',
            'vendas'      => $vendas,
            'totalVendas' => $totalVendas,
            'topProdutos' => $topProdutos,
            'dataInicio'  => $dataInicio,
            'dataFim'     => $dataFim,
        ]);
    }

    // GET /relatorios/caixa
    public function caixa(): void
    {
        $empresaId  = Auth::empresaId();
        $dataInicio = $this->input('data_inicio', date('Y-m-01'));
        $dataFim    = $this->input('data_fim', date('Y-m-d'));

        $movimentacoes = $this->caixaModel->findByEmpresa($empresaId, [
            'data_inicio' => $dataInicio,
            'data_fim'    => $dataFim,
        ]);

        $totalEntradas  = $this->caixaModel->totalEntradas($empresaId, $dataInicio, $dataFim);
        $totalSaidas    = $this->caixaModel->totalSaidas($empresaId, $dataInicio, $dataFim);
        $despesasCat    = $this->caixaModel->despesasPorCategoria($empresaId, $dataInicio, $dataFim);

        $this->view('relatorios.caixa', [
            'title'          => 'Relatório de Caixa',
            'movimentacoes'  => $movimentacoes,
            'totalEntradas'  => $totalEntradas,
            'totalSaidas'    => $totalSaidas,
            'saldo'          => $totalEntradas - $totalSaidas,
            'despesasCat'    => $despesasCat,
            'dataInicio'     => $dataInicio,
            'dataFim'        => $dataFim,
        ]);
    }

    // GET /relatorios/vendas/pdf
    public function vendasPdf(): void
    {
        $empresaId  = Auth::empresaId();
        $dataInicio = $this->input('data_inicio', date('Y-m-01'));
        $dataFim    = $this->input('data_fim', date('Y-m-d'));

        $vendas      = $this->vendaModel->findByEmpresa($empresaId, ['data_inicio' => $dataInicio, 'data_fim' => $dataFim]);
        $totalVendas = array_sum(array_column($vendas, 'valor_total'));

        ob_start();
        include VIEWS_PATH . '/relatorios/pdf_vendas.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream("relatorio_vendas_{$dataInicio}_{$dataFim}.pdf", ['Attachment' => true]);
        exit;
    }

    // GET /relatorios/vendas/excel
    public function vendasExcel(): void
    {
        $empresaId  = Auth::empresaId();
        $dataInicio = $this->input('data_inicio', date('Y-m-01'));
        $dataFim    = $this->input('data_fim', date('Y-m-d'));

        $vendas = $this->vendaModel->findByEmpresa($empresaId, ['data_inicio' => $dataInicio, 'data_fim' => $dataFim]);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Vendas');

        // Cabeçalho
        $headers = ['ID', 'Data', 'Cliente', 'Forma Pagamento', 'Subtotal', 'Desconto', 'Total', 'Status'];
        foreach ($headers as $i => $header) {
            $sheet->setCellValueByColumnAndRow($i + 1, 1, $header);
        }

        // Dados
        foreach ($vendas as $row => $venda) {
            $sheet->setCellValueByColumnAndRow(1, $row + 2, $venda['id']);
            $sheet->setCellValueByColumnAndRow(2, $row + 2, $venda['data_venda']);
            $sheet->setCellValueByColumnAndRow(3, $row + 2, $venda['cliente_nome'] ?? 'Consumidor Final');
            $sheet->setCellValueByColumnAndRow(4, $row + 2, $venda['forma_pagamento']);
            $sheet->setCellValueByColumnAndRow(5, $row + 2, $venda['valor_subtotal']);
            $sheet->setCellValueByColumnAndRow(6, $row + 2, $venda['desconto']);
            $sheet->setCellValueByColumnAndRow(7, $row + 2, $venda['valor_total']);
            $sheet->setCellValueByColumnAndRow(8, $row + 2, $venda['status']);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"relatorio_vendas_{$dataInicio}_{$dataFim}.xlsx\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    // GET /relatorios/caixa/pdf
    public function caixaPdf(): void
    {
        $empresaId  = Auth::empresaId();
        $dataInicio = $this->input('data_inicio', date('Y-m-01'));
        $dataFim    = $this->input('data_fim', date('Y-m-d'));

        $movimentacoes = $this->caixaModel->findByEmpresa($empresaId, ['data_inicio' => $dataInicio, 'data_fim' => $dataFim]);
        $totalEntradas = $this->caixaModel->totalEntradas($empresaId, $dataInicio, $dataFim);
        $totalSaidas   = $this->caixaModel->totalSaidas($empresaId, $dataInicio, $dataFim);

        ob_start();
        include VIEWS_PATH . '/relatorios/pdf_caixa.php';
        $html = ob_get_clean();

        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("relatorio_caixa_{$dataInicio}_{$dataFim}.pdf", ['Attachment' => true]);
        exit;
    }
}
