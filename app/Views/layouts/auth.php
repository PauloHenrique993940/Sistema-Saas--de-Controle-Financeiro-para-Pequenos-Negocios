<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Acesso') ?> | FinancePro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/css/app.css" rel="stylesheet">
</head>

<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-card">
            <?php $content = $content ?? ''; ?>
            <div class="auth-logo">
                <i class="bi bi-graph-up-arrow"></i>
                <span>FinancePro</span>
            </div>

            <?php
            $flashSuccess = $_SESSION['flash']['success'] ?? null;
            $flashError   = $_SESSION['flash']['error']   ?? null;
            unset($_SESSION['flash']['success'], $_SESSION['flash']['error']);
            ?>
            <?php if ($flashSuccess): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($flashError) ?></div>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>