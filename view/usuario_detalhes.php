<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

include __DIR__ . '/template_cabecalho.php';
?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Detalhes do usuário</h1>
        <a href="index.php?c=usuario" class="btn btn-light">Listagem</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <?php if (!empty($usuario->foto)): ?>
                        <img src="uploads/<?= htmlspecialchars($usuario->foto) ?>" alt="Foto do usuário"
                             style="width:160px;height:160px;object-fit:cover;border-radius:50%;">
                    <?php else: ?>
                        <div class="text-muted py-5">Sem foto</div>
                    <?php endif; ?>
                </div>

                <div class="col-md-9">
                    <h3 class="mb-3"><?= htmlspecialchars($usuario->nome) ?></h3>
                    <p class="mb-2"><strong>Código:</strong> <?= htmlspecialchars((string) $usuario->codigo) ?></p>
                    <p class="mb-2"><strong>Login:</strong> <?= htmlspecialchars($usuario->login) ?></p>
                    <p class="mb-0"><strong>Interesses:</strong> <?= htmlspecialchars($usuario->interesses) ?></p>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex gap-2">
            <a href="index.php?c=usuario&m=editar&id=<?= urlencode($usuario->codigo) ?>"
               class="btn btn-warning">Editar</a>
            <a href="index.php?c=usuario&m=excluir&id=<?= urlencode($usuario->codigo) ?>"
               class="btn btn-danger"
               onclick="return confirm('Deseja realmente excluir este usuário?');">Excluir</a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/template_rodape.php'; ?>
