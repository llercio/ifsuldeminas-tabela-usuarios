<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

include __DIR__ . '/template_cabecalho.php';
?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Lista de Usuários</h1>
        <div class="d-flex gap-2">
            <a href="index.php?c=usuario" class="btn btn-outline-secondary btn-sm">Tabela</a>
            <a href="index.php?c=usuario&m=adicionar" class="btn btn-primary btn-sm">+ Novo usuário</a>
        </div>
    </div>

    <?php if (empty($usuarios)): ?>
        <p class="text-muted">Nenhum usuário cadastrado ainda.</p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            <?php foreach ($usuarios as $u): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($u->foto)): ?>
                            <img src="uploads/<?= htmlspecialchars($u->foto) ?>" class="card-img-top"
                                 alt="Foto de <?= htmlspecialchars($u->nome) ?>"
                                 style="height:180px;object-fit:cover;">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center"
                                 style="height:180px;">
                                <span class="text-muted">Sem foto</span>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($u->nome) ?></h5>
                            <p class="card-text mb-1"><strong>Código:</strong> <?= htmlspecialchars((string) $u->codigo) ?></p>
                            <p class="card-text mb-1"><strong>Login:</strong> <?= htmlspecialchars($u->login) ?></p>
                            <p class="card-text mb-0"><strong>Interesses:</strong> <?= htmlspecialchars($u->interesses) ?></p>
                        </div>

                        <div class="card-footer d-flex gap-1">
                            <a href="index.php?c=usuario&m=detalhes&id=<?= urlencode($u->codigo) ?>"
                               class="btn btn-sm btn-info">Ver</a>
                            <a href="index.php?c=usuario&m=editar&id=<?= urlencode($u->codigo) ?>"
                               class="btn btn-sm btn-warning">Editar</a>
                            <a href="index.php?c=usuario&m=excluir&id=<?= urlencode($u->codigo) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Deseja realmente excluir este usuário?');">Excluir</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/template_rodape.php'; ?>
