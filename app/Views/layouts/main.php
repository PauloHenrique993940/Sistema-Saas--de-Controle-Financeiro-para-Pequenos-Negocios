<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="<?= \App\Core\Auth::tema() ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($title ?? 'Controle Financeiro') ?> | FinancePro</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- App CSS -->
    <link href="/assets/css/app.css" rel="stylesheet">
</head>

<body class="<?= \App\Core\Auth::tema() === 'dark' ? 'dark-mode' : '' ?>">

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-graph-up-arrow me-2"></i>
            <span>FinancePro</span>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/dashboard') ? 'active' : '' ?>" href="/dashboard">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <?php if (\App\Core\Auth::isGerente()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/clientes') ? 'active' : '' ?>" href="/clientes">
                            <i class="bi bi-people"></i> Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/produtos') ? 'active' : '' ?>" href="/produtos">
                            <i class="bi bi-box-seam"></i> Produtos
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/vendas') ? 'active' : '' ?>" href="/vendas">
                        <i class="bi bi-cart3"></i> Vendas
                    </a>
                </li>
                <?php if (\App\Core\Auth::isGerente()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/caixa') ? 'active' : '' ?>" href="/caixa">
                            <i class="bi bi-cash-stack"></i> Caixa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/relatorios') ? 'active' : '' ?>" href="/relatorios">
                            <i class="bi bi-file-earmark-bar-graph"></i> Relatórios
                        </a>
                    </li>
                <?php endif; ?>
                <?php if (\App\Core\Auth::isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/usuarios') ? 'active' : '' ?>" href="/usuarios">
                            <i class="bi bi-person-gear"></i> Usuários
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">

        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg top-navbar">
            <div class="container-fluid">
                <button class="btn btn-sm sidebar-toggle me-3" id="sidebarToggle">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <nav aria-label="breadcrumb" class="flex-grow-1">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/dashboard">Início</a></li>
                        <li class="breadcrumb-item active"><?= htmlspecialchars($title ?? '') ?></li>
                    </ol>
                </nav>

                <div class="d-flex align-items-center gap-2">
                    <!-- Alerta estoque -->
                    <button class="btn btn-sm btn-outline-secondary position-relative" title="Notificações">
                        <i class="bi bi-bell"></i>
                    </button>

                    <!-- Toggle Tema -->
                    <button class="btn btn-sm btn-outline-secondary" id="toggleTema" title="Alternar Tema">
                        <i class="bi bi-<?= \App\Core\Auth::tema() === 'dark' ? 'sun' : 'moon' ?>"></i>
                    </button>

                    <!-- Perfil -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>
                            <?= htmlspecialchars(\App\Core\Auth::user()['nome'] ?? '') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/perfil"><i class="bi bi-person me-2"></i>Meu Perfil</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Sair</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        <div class="container-fluid pt-3 px-4">
            <?php
            $flashSuccess = $_SESSION['flash']['success'] ?? null;
            $flashError   = $_SESSION['flash']['error']   ?? null;
            unset($_SESSION['flash']['success'], $_SESSION['flash']['error']);
            ?>
            <?php if ($flashSuccess): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flashSuccess) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($flashError) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Page Content -->
        <div class="container-fluid px-4 py-2">
            <?= $content ?>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <!-- App JS -->
    <script src="/assets/js/app.js"></script>
</body>

</html>