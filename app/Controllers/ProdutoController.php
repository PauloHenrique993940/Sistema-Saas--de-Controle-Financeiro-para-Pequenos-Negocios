<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Produto;

class ProdutoController extends Controller
{
    private Produto $produtoModel;

    public function __construct()
    {
        $this->produtoModel = new Produto();
    }

    // GET /produtos
    public function index(): void
    {
        $empresaId = Auth::empresaId();
        $busca     = trim($this->input('busca', ''));
        $categoria = trim($this->input('categoria', ''));

        $produtos   = $this->produtoModel->findByEmpresa($empresaId, $busca, $categoria);
        $categorias = $this->produtoModel->categorias($empresaId);
        $alertas    = $this->produtoModel->estoqueBaixo($empresaId);

        $this->view('produtos.index', [
            'title'      => 'Produtos',
            'produtos'   => $produtos,
            'categorias' => $categorias,
            'alertas'    => $alertas,
            'busca'      => $busca,
            'categoria'  => $categoria,
        ]);
    }

    // GET /produtos/novo
    public function create(): void
    {
        $categorias = $this->produtoModel->categorias(Auth::empresaId());
        $this->view('produtos.form', ['title' => 'Novo Produto', 'produto' => null, 'categorias' => $categorias]);
    }

    // POST /produtos
    public function store(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/produtos/novo');
        }

        $data   = $this->getFormData();
        $errors = $this->validate($data, [
            'nome'        => 'required|min:2',
            'preco_venda' => 'required|numeric',
        ]);

        if (!empty($errors)) {
            $this->flash('error', 'Preencha os campos obrigatórios corretamente.');
            $this->redirect('/produtos/novo');
        }

        $data['empresa_id'] = Auth::empresaId();
        $data['ativo']      = true;

        $this->produtoModel->create($data);
        $this->flash('success', 'Produto cadastrado com sucesso!');
        $this->redirect('/produtos');
    }

    // GET /produtos/{id}/editar
    public function edit(string $id): void
    {
        $produto    = $this->findOrFail((int) $id);
        $categorias = $this->produtoModel->categorias(Auth::empresaId());
        $this->view('produtos.form', ['title' => 'Editar Produto', 'produto' => $produto, 'categorias' => $categorias]);
    }

    // POST /produtos/{id}
    public function update(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->back();
        }

        $produto = $this->findOrFail((int) $id);
        $data    = $this->getFormData();

        $this->produtoModel->update($produto['id'], $data);
        $this->flash('success', 'Produto atualizado com sucesso!');
        $this->redirect('/produtos');
    }

    // POST /produtos/{id}/excluir
    public function destroy(string $id): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/produtos');
        }

        $produto = $this->findOrFail((int) $id);
        $this->produtoModel->update($produto['id'], ['ativo' => false]);
        $this->flash('success', 'Produto removido com sucesso!');
        $this->redirect('/produtos');
    }

    private function findOrFail(int $id): array
    {
        $produto = $this->produtoModel->findOne([
            'id'         => $id,
            'empresa_id' => Auth::empresaId(),
        ]);

        if (!$produto) {
            $this->flash('error', 'Produto não encontrado.');
            $this->redirect('/produtos');
        }

        return $produto;
    }

    private function getFormData(): array
    {
        return [
            'nome'           => trim($this->input('nome', '')),
            'codigo'         => trim($this->input('codigo', '')),
            'categoria'      => trim($this->input('categoria', '')),
            'descricao'      => trim($this->input('descricao', '')),
            'preco_custo'    => (float) str_replace(',', '.', $this->input('preco_custo', '0')),
            'preco_venda'    => (float) str_replace(',', '.', $this->input('preco_venda', '0')),
            'estoque_atual'  => (int) $this->input('estoque_atual', 0),
            'estoque_minimo' => (int) $this->input('estoque_minimo', 0),
        ];
    }
}
