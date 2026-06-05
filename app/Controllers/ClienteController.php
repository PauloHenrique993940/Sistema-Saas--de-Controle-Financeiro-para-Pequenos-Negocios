<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Cliente;

class ClienteController extends Controller
{
    private Cliente $clienteModel;

    public function __construct()
    {
        $this->clienteModel = new Cliente();
    }

    // GET /clientes
    public function index(): void
    {
        $empresaId = Auth::empresaId();
        $busca     = trim($this->input('busca', ''));
        $clientes  = $this->clienteModel->findByEmpresa($empresaId, $busca);

        $this->view('clientes.index', [
            'title'    => 'Clientes',
            'clientes' => $clientes,
            'busca'    => $busca,
        ]);
    }

    // GET /clientes/novo
    public function create(): void
    {
        $this->view('clientes.form', ['title' => 'Novo Cliente', 'cliente' => null]);
    }

    // POST /clientes
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/clientes/novo');
        }

        $data = $this->getFormData();
        $errors = $this->validate($data, ['nome' => 'required|min:2']);

        if (!empty($errors)) {
            $this->flash('error', 'Nome é obrigatório.');
            $this->redirect('/clientes/novo');
        }

        $data['empresa_id'] = Auth::empresaId();
        $data['ativo']      = true;

        $this->clienteModel->create($data);
        $this->flash('success', 'Cliente cadastrado com sucesso!');
        $this->redirect('/clientes');
    }

    // GET /clientes/{id}/editar
    public function edit(string $id): void
    {
        $cliente = $this->findOrFail((int) $id);
        $this->view('clientes.form', ['title' => 'Editar Cliente', 'cliente' => $cliente]);
    }

    // POST /clientes/{id}
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->back();
        }

        $cliente = $this->findOrFail((int) $id);
        $data    = $this->getFormData();

        $this->clienteModel->update($cliente['id'], $data);
        $this->flash('success', 'Cliente atualizado com sucesso!');
        $this->redirect('/clientes');
    }

    // POST /clientes/{id}/excluir
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/clientes');
        }

        $cliente = $this->findOrFail((int) $id);
        // Soft delete
        $this->clienteModel->update($cliente['id'], ['ativo' => false]);
        $this->flash('success', 'Cliente removido com sucesso!');
        $this->redirect('/clientes');
    }

    // GET /clientes/{id}
    public function show(string $id): void
    {
        $cliente  = $this->findOrFail((int) $id);
        $historico = $this->clienteModel->historicoCompras($cliente['id'], Auth::empresaId());
        $totalGasto = $this->clienteModel->totalGasto($cliente['id']);

        $this->view('clientes.show', [
            'title'      => 'Detalhes do Cliente',
            'cliente'    => $cliente,
            'historico'  => $historico,
            'totalGasto' => $totalGasto,
        ]);
    }

    private function findOrFail(int $id): array
    {
        $cliente = $this->clienteModel->findOne([
            'id'         => $id,
            'empresa_id' => Auth::empresaId(),
        ]);

        if (!$cliente) {
            $this->flash('error', 'Cliente não encontrado.');
            $this->redirect('/clientes');
        }

        return $cliente;
    }

    private function getFormData(): array
    {
        return [
            'nome'     => trim($this->input('nome', '')),
            'cpf_cnpj' => trim($this->input('cpf_cnpj', '')),
            'email'    => trim($this->input('email', '')),
            'telefone' => trim($this->input('telefone', '')),
            'endereco' => trim($this->input('endereco', '')),
            'cidade'   => trim($this->input('cidade', '')),
            'estado'   => trim($this->input('estado', '')),
        ];
    }
}
