<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

include __DIR__ . '/template_cabecalho.php';
?>
<div class="container mt-4">
    <div class="mb-3">
        <h1>Controle de acesso</h1>
    </div>

    <?php if (!empty($erros)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erros) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?c=login&m=login"
          class="card p-4 shadow-sm" style="max-width: 480px;">

        <div class="mb-3">
            <label for="usuario" class="form-label">Usuário</label>
            <input type="text" class="form-control" id="usuario" name="login" required autofocus>
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" required>
        </div>

        <button type="submit" class="btn btn-success">Entrar</button>
    </form>
</div>
<?php include __DIR__ . '/template_rodape.php'; ?>
