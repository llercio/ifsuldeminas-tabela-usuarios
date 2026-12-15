// Alternância de tema claro/escuro (Bootstrap 5.3 color modes)
(function () {
    var btn = document.getElementById('btn-tema');
    if (!btn) {
        return;
    }

    function aplicar(tema) {
        document.documentElement.setAttribute('data-bs-theme', tema);
        try {
            localStorage.setItem('tema', tema);
        } catch (e) {
            // localStorage indisponível: o tema vale só nesta visita
        }
        btn.textContent = tema === 'dark' ? '☀️' : '🌙';
        btn.title = tema === 'dark'
            ? 'Mudar para tema claro'
            : 'Mudar para tema escuro';
    }

    btn.addEventListener('click', function () {
        var atual = document.documentElement.getAttribute('data-bs-theme');
        aplicar(atual === 'dark' ? 'light' : 'dark');
    });

    aplicar(document.documentElement.getAttribute('data-bs-theme') || 'light');
})();
