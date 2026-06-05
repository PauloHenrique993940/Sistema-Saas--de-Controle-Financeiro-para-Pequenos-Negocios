<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Venda;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Produto;

class DashboardController extends Controller
{
    private Venda $vendaModel;
    private Caixa $caixaModel;
    private Cliente $clienteModel;
    private Produto $produtoModel;

    public function __construct()
    {
        $this->vendaModel   = new Venda();
        $this->caixaModel   = new Caixa();
        $this->clienteModel = new Cliente();
        $this->produtoModel = new Produto();
    }

    // GET /dashboard
    public function index(): void
    {
        $empresaId = Auth::empresaId();
        $mes       = (int) date('m');
        $ano       = (int) date('Y');
        $hoje      = date('Y-m-d');
        $inicioMes = date('Y-m-01');

        $faturamento    = $this->vendaModel->faturamentoMes($empresaId, $mes, $ano);
        $qtdVendas      = $this->vendaModel->quantidadeMes($empresaId, $mes, $ano);
        $ticketMedio    = $this->vendaModel->ticketMedio($empresaId, $mes, $ano);
        $totalEntradas  = $this->caixaModel->totalEntradas($empresaId, $inicioMes, $hoje);
        $totalSaidas    = $this->caixaModel->totalSaidas($empresaId, $inicioMes, $hoje);
        $lucro          = $totalEntradas - $totalSaidas;
        $topProdutos    = $this->vendaModel->produtosMaisVendidos($empresaId, 5);
        $topClientes    = $this->vendaModel->clientesMaisAtivos($empresaId, 5);
        $estoqueBaixo   = $this->produtoModel->estoqueBaixo($empresaId);

        // Dados para gráficos
        $receitaMensal  = $this->vendaModel->receitaMensalAno($empresaId, $ano);
        $fluxoCaixa     = $this->caixaModel->fluxoMensal($empresaId, $ano);
        $despesasCat    = $this->caixaModel->despesasPorCategoria($empresaId, $inicioMes, $hoje);

        $this->view('dashboard.index', [
            'title'         => 'Dashboard',
            'faturamento'   => $faturamento,
            'qtdVendas'     => $qtdVendas,
            'ticketMedio'   => $ticketMedio,
            'lucro'         => $lucro,
            'totalEntradas' => $totalEntradas,
            'totalSaidas'   => $totalSaidas,
            'topProdutos'   => $topProdutos,
            'topClientes'   => $topClientes,
            'estoqueBaixo'  => $estoqueBaixo,
            'receitaMensal' => json_encode($receitaMensal),
            'fluxoCaixa'    => json_encode($fluxoCaixa),
            'despesasCat'   => json_encode($despesasCat),
        ]);
    }
}
