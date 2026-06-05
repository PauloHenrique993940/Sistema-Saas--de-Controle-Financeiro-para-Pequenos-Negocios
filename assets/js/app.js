/* ============================================================
   FinancePro — JavaScript Principal
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {
    // ------------------------------------------------------------------
    // Sidebar Toggle (mobile e desktop)
    // ------------------------------------------------------------------
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth < 768) {
                sidebar.classList.toggle('open');
            } else {
                sidebar.classList.toggle('collapsed');
                mainContent?.classList.toggle('expanded');
            }
        });

        // Fechar sidebar ao clicar fora (mobile)
        document.addEventListener('click', function (e) {
            if (
                window.innerWidth < 768 &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(e.target) &&
                !sidebarToggle.contains(e.target)
            ) {
                sidebar.classList.remove('open');
            }
        });
    }

    // ------------------------------------------------------------------
    // Toggle Tema (Dark / Light)
    // ------------------------------------------------------------------
    const toggleTema = document.getElementById('toggleTema');
    if (toggleTema) {
        toggleTema.addEventListener('click', function () {
            fetch('/tema', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN':
                        document.querySelector('meta[name="csrf-token"]')
                            ?.content ?? '',
                },
            })
                .then((r) => r.json())
                .then((data) => {
                    const html = document.documentElement;
                    html.setAttribute('data-bs-theme', data.tema);
                    document.body.classList.toggle(
                        'dark-mode',
                        data.tema === 'dark'
                    );

                    const icon = toggleTema.querySelector('i');
                    if (icon) {
                        icon.className =
                            data.tema === 'dark' ? 'bi bi-sun' : 'bi bi-moon';
                    }
                })
                .catch(() => {});
        });
    }

    // ------------------------------------------------------------------
    // Auto-dismiss de alerts após 5 segundos
    // ------------------------------------------------------------------
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert?.close();
        }, 5000);
    });

    // ------------------------------------------------------------------
    // Confirmação genérica para formulários de exclusão
    // ------------------------------------------------------------------
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // ------------------------------------------------------------------
    // Máscara de telefone simples
    // ------------------------------------------------------------------
    document
        .querySelectorAll('input[name="telefone"]')
        .forEach(function (input) {
            input.addEventListener('input', function () {
                let v = input.value.replace(/\D/g, '').slice(0, 11);
                if (v.length > 10) {
                    v = v.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
                } else {
                    v = v.replace(/^(\d{2})(\d{4})(\d{0,4})$/, '($1) $2-$3');
                }
                input.value = v;
            });
        });

    // ------------------------------------------------------------------
    // Máscara CPF/CNPJ simples
    // ------------------------------------------------------------------
    document.querySelectorAll('#cpfCnpj').forEach(function (input) {
        input.addEventListener('input', function () {
            let v = input.value.replace(/\D/g, '').slice(0, 14);
            if (v.length <= 11) {
                v = v
                    .replace(/(\d{3})(\d)/, '$1.$2')
                    .replace(/(\d{3})(\d)/, '$1.$2')
                    .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            } else {
                v = v
                    .replace(/^(\d{2})(\d)/, '$1.$2')
                    .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                    .replace(/\.(\d{3})(\d)/, '.$1/$2')
                    .replace(/(\d{4})(\d)/, '$1-$2');
            }
            input.value = v;
        });
    });

    // ------------------------------------------------------------------
    // Tooltip Bootstrap (todos os elementos com data-bs-toggle="tooltip")
    // ------------------------------------------------------------------
    document
        .querySelectorAll('[data-bs-toggle="tooltip"]')
        .forEach(function (el) {
            bootstrap.Tooltip.getOrCreateInstance(el);
        });
});
