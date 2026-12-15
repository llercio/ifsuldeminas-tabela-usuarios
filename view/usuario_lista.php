<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

include __DIR__ . '/template_cabecalho.php';
?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1>Lista de Usuários</h1>

        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form method="post" action="index.php?c=usuario&m=pesquisar" class="d-flex">
                <input type="search" name="pesquisar" class="form-control form-control-sm"
                       placeholder="Pesquisar nome ou login..."
                       value="<?= htmlspecialchars($termo_busca ?? '') ?>">
                <button type="submit" class="btn btn-outline-primary btn-sm ms-1">Pesquisar</button>
            </form>

            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                        data-bs-toggle="dropdown">Interesses</button>
                <ul class="dropdown-menu">
                    <?php foreach (opcoes_interesses() as $opcao): ?>
                        <li>
                            <a class="dropdown-item"
                               href="index.php?c=usuario&m=interesse&interesse=<?= urlencode($opcao) ?>">
                                <?= htmlspecialchars($opcao) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a href="index.php?c=usuario&m=cards" class="btn btn-outline-secondary btn-sm">Cards</a>
            <a href="index.php?c=usuario&m=adicionar" class="btn btn-primary btn-sm">+ Novo usuário</a>
        </div>
    </div>

    <?php if (!empty($termo_busca)): ?>
        <p class="text-muted">
            Resultados para: <strong><?= htmlspecialchars($termo_busca) ?></strong>
            - <a href="index.php?c=usuario">limpar</a>
        </p>
    <?php endif; ?>

    <?php if (!empty($filtro_interesse)): ?>
        <p class="text-muted">
            Filtrando por interesse: <strong><?= htmlspecialchars($filtro_interesse) ?></strong>
            - <a href="index.php?c=usuario">limpar</a>
        </p>
    <?php endif; ?>

    <?php if (empty($usuarios)): ?>
        <p class="text-muted">Nenhum usuário encontrado.</p>
    <?php else: ?>
        <table id="tabela-usuarios" class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>Interesses</th>
                    <th>Login</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td>
                            <?php if (!empty($u->foto)): ?>
                                <img src="uploads/<?= htmlspecialchars($u->foto) ?>"
                                     alt="Foto de <?= htmlspecialchars($u->nome) ?>"
                                     style="height:40px;width:40px;object-fit:cover;border-radius:50%;">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars((string) $u->codigo) ?></td>
                        <td><?= htmlspecialchars($u->nome) ?></td>
                        <td><?= htmlspecialchars($u->interesses) ?></td>
                        <td><?= htmlspecialchars($u->login) ?></td>
                        <td class="text-nowrap">
                            <a href="index.php?c=usuario&m=detalhes&id=<?= urlencode($u->codigo) ?>"
                               class="btn btn-sm btn-info">Ver</a>
                            <a href="index.php?c=usuario&m=editar&id=<?= urlencode($u->codigo) ?>"
                               class="btn btn-sm btn-warning">Editar</a>
                            <a href="index.php?c=usuario&m=excluir&id=<?= urlencode($u->codigo) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Deseja realmente excluir este usuário?');">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/template_rodape.php'; ?>
