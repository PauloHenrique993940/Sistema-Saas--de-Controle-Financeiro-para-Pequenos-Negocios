<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    // GET /usuarios
    public function index(): void
    {
        if (!Auth::isAdmin()) {
            $this->flash('error', 'Acesso negado.');
            $this->redirect('/dashboard');
        }

        $usuarios = $this->usuarioModel->findByEmpresa(Auth::empresaId());
        $this->view('usuarios.index', ['title' => 'Usuários', 'usuarios' => $usuarios]);
    }

    // GET /usuarios/novo
    public function create(): void
    {
        if (!Auth::isAdmin()) {
            $this->flash('error', 'Acesso negado.');
            $this->redirect('/dashboard');
        }
        $this->view('usuarios.form', ['title' => 'Novo Usuário', 'usuario' => null]);
    }

    // POST /usuarios
    public function store(): void
    {
        if (!Auth::isAdmin() || !$this->verifyCsrf()) {
            $this->flash('error', 'Acesso negado.');
            $this->redirect('/usuarios');
        }

        $data = [
            'nome'   => trim($this->input('nome', '')),
            'email'  => trim($this->input('email', '')),
            'senha'  => $this->input('senha', ''),
            'perfil' => $this->input('perfil', 'operador'),
        ];

        $errors = $this->validate($data, [
            'nome'  => 'required|min:2',
            'email' => 'required|email',
            'senha' => 'required|min:8',
        ]);

        if (!empty($errors)) {
            $this->flash('error', implode(' ', array_merge(...array_values($errors))));
            $this->redirect('/usuarios/novo');
        }

        if ($this->usuarioModel->findByEmail($data['email'])) {
            $this->flash('error', 'E-mail já em uso.');
            $this->redirect('/usuarios/novo');
        }

        $this->usuarioModel->create([
            'empresa_id' => Auth::empresaId(),
            'nome'       => $data['nome'],
            'email'      => $data['email'],
            'senha'      => password_hash($data['senha'], PASSWORD_BCRYPT),
            'perfil'     => $data['perfil'],
            'ativo'      => true,
            'tema'       => 'light',
        ]);

        $this->flash('success', 'Usuário criado com sucesso!');
        $this->redirect('/usuarios');
    }

    // GET /usuarios/{id}/editar
    public function edit(string $id): void
    {
        if (!Auth::isAdmin()) {
            $this->flash('error', 'Acesso negado.');
            $this->redirect('/dashboard');
        }

        $usuario = $this->findOrFail((int) $id);
        $this->view('usuarios.form', ['title' => 'Editar Usuário', 'usuario' => $usuario]);
    }

    // POST /usuarios/{id}
    public function update(string $id): void
    {
        if (!Auth::isAdmin() || !$this->verifyCsrf()) {
            $this->flash('error', 'Acesso negado.');
            $this->redirect('/usuarios');
        }

        $usuario = $this->findOrFail((int) $id);
        $data    = [
            'nome'   => trim($this->input('nome', '')),
            'perfil' => $this->input('perfil', 'operador'),
            'ativo'  => $this->input('ativo', '1') === '1',
        ];

        $novaSenha = $this->input('senha', '');
        if (!empty($novaSenha)) {
            if (strlen($novaSenha) < 8) {
                $this->flash('error', 'A senha deve ter no mínimo 8 caracteres.');
                $this->redirect("/usuarios/{$id}/editar");
            }
            $data['senha'] = password_hash($novaSenha, PASSWORD_BCRYPT);
        }

        $this->usuarioModel->update($usuario['id'], $data);
        $this->flash('success', 'Usuário atualizado com sucesso!');
        $this->redirect('/usuarios');
    }

    // GET /perfil
    public function profile(): void
    {
        $usuario = $this->usuarioModel->findById(Auth::id());
        $this->view('usuarios.perfil', ['title' => 'Meu Perfil', 'usuario' => $usuario]);
    }

    // POST /perfil
    public function updateProfile(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/perfil');
        }

        $id   = Auth::id();
        $data = ['nome' => trim($this->input('nome', ''))];

        $novaSenha = $this->input('senha', '');
        if (!empty($novaSenha)) {
            if (strlen($novaSenha) < 8) {
                $this->flash('error', 'A senha deve ter no mínimo 8 caracteres.');
                $this->redirect('/perfil');
            }
            $data['senha'] = password_hash($novaSenha, PASSWORD_BCRYPT);
        }

        $this->usuarioModel->update($id, $data);
        $_SESSION['user']['nome'] = $data['nome'];
        $this->flash('success', 'Perfil atualizado com sucesso!');
        $this->redirect('/perfil');
    }

    // POST /tema
    public function toggleTema(): void
    {
        $novoTema = Auth::tema() === 'light' ? 'dark' : 'light';
        $this->usuarioModel->updateTema(Auth::id(), $novoTema);
        $_SESSION['tema'] = $novoTema;
        $_SESSION['user']['tema'] = $novoTema;
        $this->json(['tema' => $novoTema]);
    }

    private function findOrFail(int $id): array
    {
        $usuario = $this->usuarioModel->findOne([
            'id'         => $id,
            'empresa_id' => Auth::empresaId(),
        ]);

        if (!$usuario) {
            $this->flash('error', 'Usuário não encontrado.');
            $this->redirect('/usuarios');
        }

        return $usuario;
    }
}
