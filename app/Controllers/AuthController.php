<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Usuario;
use App\Models\Empresa;

class AuthController extends Controller
{
    private Usuario $usuarioModel;
    private Empresa $empresaModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
        $this->empresaModel = new Empresa();
    }

    // GET /login
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth.login', ['title' => 'Login'], 'auth');
    }

    // POST /login
    public function login(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token de segurança inválido.');
            $this->redirect('/login');
        }

        $email = trim($this->input('email', ''));
        $senha = $this->input('senha', '');

        $errors = $this->validate(
            ['email' => $email, 'senha' => $senha],
            ['email' => 'required|email', 'senha' => 'required']
        );

        if (!empty($errors)) {
            $this->flash('error', 'Preencha e-mail e senha corretamente.');
            $this->redirect('/login');
        }

        $usuario = $this->usuarioModel->findByEmail($email);

        if (!$usuario || !password_verify($senha, $usuario['senha'])) {
            $this->flash('error', 'E-mail ou senha incorretos.');
            $this->redirect('/login');
        }

        if (!$usuario['ativo']) {
            $this->flash('error', 'Conta desativada. Entre em contato com o suporte.');
            $this->redirect('/login');
        }

        Auth::login($usuario);
        $this->redirect('/dashboard');
    }

    // GET /logout
    public function logout(): void
    {
        Auth::logout();
        $this->redirect('/login');
    }

    // GET /registro
    public function registerForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
        $this->view('auth.register', ['title' => 'Criar Conta'], 'auth');
    }

    // POST /registro
    public function register(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token de segurança inválido.');
            $this->redirect('/registro');
        }

        $data = [
            'empresa_nome' => trim($this->input('empresa_nome', '')),
            'nome'         => trim($this->input('nome', '')),
            'email'        => trim($this->input('email', '')),
            'senha'        => $this->input('senha', ''),
            'senha_conf'   => $this->input('senha_confirmacao', ''),
        ];

        $errors = $this->validate($data, [
            'empresa_nome' => 'required|min:2',
            'nome'         => 'required|min:2',
            'email'        => 'required|email',
            'senha'        => 'required|min:8',
        ]);

        if ($data['senha'] !== $data['senha_conf']) {
            $errors['senha'][] = 'As senhas não conferem.';
        }

        if (!empty($errors)) {
            $this->flash('error', implode(' ', array_merge(...array_values($errors))));
            $this->redirect('/registro');
        }

        if ($this->usuarioModel->findByEmail($data['email'])) {
            $this->flash('error', 'Este e-mail já está em uso.');
            $this->redirect('/registro');
        }

        // Criar empresa
        $empresaId = $this->empresaModel->create([
            'nome'  => $data['empresa_nome'],
            'ativo' => true,
            'plano' => 'basico',
        ]);

        // Criar usuário admin
        $this->usuarioModel->create([
            'empresa_id' => $empresaId,
            'nome'       => $data['nome'],
            'email'      => $data['email'],
            'senha'      => password_hash($data['senha'], PASSWORD_BCRYPT),
            'perfil'     => 'admin',
            'ativo'      => true,
            'tema'       => 'light',
        ]);

        $this->flash('success', 'Conta criada com sucesso! Faça login.');
        $this->redirect('/login');
    }

    // GET /recuperar-senha
    public function forgotForm(): void
    {
        $this->view('auth.forgot', ['title' => 'Recuperar Senha'], 'auth');
    }

    // POST /recuperar-senha
    public function forgot(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/recuperar-senha');
        }

        $email   = trim($this->input('email', ''));
        $usuario = $this->usuarioModel->findByEmail($email);

        // Resposta genérica por segurança
        if ($usuario) {
            $token = bin2hex(random_bytes(32));
            $this->usuarioModel->setRecoveryToken($usuario['id'], $token);
            // Em produção: enviar e-mail com o link de recuperação
            // EmailService::sendRecovery($email, $token);
        }

        $this->flash('success', 'Se o e-mail existir, você receberá as instruções em breve.');
        $this->redirect('/login');
    }

    // GET /redefinir-senha/{token}
    public function resetForm(string $token): void
    {
        $usuario = $this->usuarioModel->findByToken($token);
        if (!$usuario) {
            $this->flash('error', 'Link inválido ou expirado.');
            $this->redirect('/login');
        }
        $this->view('auth.reset', ['title' => 'Redefinir Senha', 'token' => $token], 'auth');
    }

    // POST /redefinir-senha
    public function reset(): void
    {
        if (!$this->verifyCsrf()) {
            $this->flash('error', 'Token inválido.');
            $this->redirect('/login');
        }

        $token    = $this->input('token', '');
        $senha    = $this->input('senha', '');
        $senhaCon = $this->input('senha_confirmacao', '');

        $usuario = $this->usuarioModel->findByToken($token);
        if (!$usuario) {
            $this->flash('error', 'Link inválido ou expirado.');
            $this->redirect('/login');
        }

        if (strlen($senha) < 8 || $senha !== $senhaCon) {
            $this->flash('error', 'A senha deve ter mínimo 8 caracteres e as senhas devem coincidir.');
            $this->redirect("/redefinir-senha/{$token}");
        }

        $this->usuarioModel->update($usuario['id'], [
            'senha' => password_hash($senha, PASSWORD_BCRYPT),
        ]);
        $this->usuarioModel->clearToken($usuario['id']);

        $this->flash('success', 'Senha redefinida com sucesso!');
        $this->redirect('/login');
    }
}
