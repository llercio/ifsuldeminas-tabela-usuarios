<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$logado = isset($_SESSION['usuario']);
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Usuários</title>
    <script>
        // Aplica o tema salvo ANTES de renderizar (evita a "piscada" ao abrir)
        (function () {
            var tema = localStorage.getItem('tema');
            if (tema === 'dark' || tema === 'light') {
                document.documentElement.setAttribute('data-bs-theme', tema);
            }
        })();
    </script>
    <link rel="stylesheet" href="assets/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="assets/vendor/datatables/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php?c=usuario">Sistema de Usuários</a>

        <div class="ms-auto d-flex gap-2 align-items-center">
            <button id="btn-tema" class="btn btn-outline-light btn-sm" type="button"
                    title="Alternar tema claro/escuro">🌙</button>
            <?php if ($logado): ?>
                <span class="text-white-50 small">Olá, <?= htmlspecialchars($_SESSION['usuario']->nome) ?></span>
                <a href="index.php?c=login&m=logout" class="btn btn-outline-light btn-sm">Sair</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
