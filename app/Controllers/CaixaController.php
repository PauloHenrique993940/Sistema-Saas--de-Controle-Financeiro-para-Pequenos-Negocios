<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Caixa;

class CaixaController extends Controller
{
    private Caixa $caixaModel;

    public function __construct()
    {
        $this->caixaModel = new Caixa();
    }

    // GET /caixa
    public function index(): void
    {
        $empresaId   = Auth::empresaId();
        $dataInicio  = $this->input('data_inicio', date('Y-m-01'));
        $dataFim     = $this->input('data_fim', date('Y-m-d'));
        $tipo        = $this->input('tipo', '');
        $categoria   = $this->input('categoria', '');

        $filtros = [
            'data_inicio' => $dataInicio,
            'data_fim'    => $dataFim,
            'tipo'        => $tipo,
            'categoria'   => $categoria,
        ];

        $movimentacoes = $this->caixaModel->findByEmpresa($empresaId, $filtros);
        $totalEntradas = $this->caixaModel->totalEntradas($empresaId, $dataInicio, $dataFim);
        $totalSaidas   = $this->caixaModel->totalSaidas($empresaId, $dataInicio, $dataFim);
        $saldo         = $totalEntradas - $totalSaidas;

        $this->view('caixa.index', [
            'title'          => 'Fluxo de Caixa',
            'movimentacoes'  => $movimentacoes,
            'totalEntradas'  => $totalEntradas,
            'totalSaidas'    => $totalSaidas,
            'saldo'          => $saldo,
            'filtros'        => $filtros,
        ]);
    }

    // GET /caixa/nova
    public function create(): void
    {
        $this->view('caixa.form', ['title' => 'Nova Movimentação', 'movimentacao' => null]);
    }

    // POST /caixa
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/caixa/nova');
        }

        $data   = $this->getFormData();
        $errors = $this->validate($data, [
            'descricao'         => 'required',
            'valor'             => 'required|numeric',
            'tipo'              => 'required',
            'data_movimentacao' => 'required',
        ]);

        if (!empty($errors)) {
            $this->flash('error', 'Preencha todos os campos obrigatórios.');
            $this->redirect('/caixa/nova');
        }

        $data['empresa_id'] = Auth::empresaId();
        $data['usuario_id'] = Auth::id();

        $this->caixaModel->create($data);
        $this->flash('success', 'Movimentação registrada com sucesso!');
        $this->redirect('/caixa');
    }

    // GET /caixa/{id}/editar
    public function edit(string $id): void
    {
        $movimentacao = $this->findOrFail((int) $id);
        $this->view('caixa.form', ['title' => 'Editar Movimentação', 'movimentacao' => $movimentacao]);
    }

    // POST /caixa/{id}
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->back();
        }

        $movimentacao = $this->findOrFail((int) $id);
        $data         = $this->getFormData();

        $this->caixaModel->update($movimentacao['id'], $data);
        $this->flash('success', 'Movimentação atualizada com sucesso!');
        $this->redirect('/caixa');
    }

    // POST /caixa/{id}/excluir
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/caixa');
        }

        $movimentacao = $this->findOrFail((int) $id);
        $this->caixaModel->delete($movimentacao['id']);
        $this->flash('success', 'Movimentação excluída com sucesso!');
        $this->redirect('/caixa');
    }

    private function findOrFail(int $id): array
    {
        $movimentacao = $this->caixaModel->findOne([
            'id'         => $id,
            'empresa_id' => Auth::empresaId(),
        ]);

        if (!$movimentacao) {
            $this->flash('error', 'Movimentação não encontrada.');
            $this->redirect('/caixa');
        }

        return $movimentacao;
    }

    private function getFormData(): array
    {
        return [
            'tipo'              => $this->input('tipo', ''),
            'categoria'         => trim($this->input('categoria', '')),
            'descricao'         => trim($this->input('descricao', '')),
            'valor'             => (float) str_replace(',', '.', $this->input('valor', '0')),
            'data_movimentacao' => $this->input('data_movimentacao', date('Y-m-d')),
        ];
    }
}
