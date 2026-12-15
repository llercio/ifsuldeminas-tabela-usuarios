<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

include __DIR__ . '/template_cabecalho.php';

$editando = !empty($usuario->codigo);
$opcoesInteresses = opcoes_interesses();
$selecionados = !empty($usuario->interesses)
    ? array_map('trim', explode(',', $usuario->interesses))
    : [];
?>
<div class="container mt-4">
    <div class="mb-3">
        <h1><?= $editando ? 'Editar usuário' : 'Cadastrar usuário' ?></h1>
    </div>

    <?php if (!empty($erros)): ?>
        <div class="alert alert-danger"><?= $erros ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?c=usuario&m=salvar" enctype="multipart/form-data">
        <input type="hidden" name="codigo" value="<?= htmlspecialchars((string) ($usuario->codigo ?? '')) ?>">

        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nome"
                   value="<?= htmlspecialchars($usuario->nome ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Interesses</label>
            <div>
                <?php foreach ($opcoesInteresses as $i => $opcao): ?>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="interesses[]"
                               id="interesse<?= $i ?>" value="<?= htmlspecialchars($opcao) ?>"
                               <?= in_array($opcao, $selecionados, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="interesse<?= $i ?>">
                            <?= htmlspecialchars($opcao) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mb-3">
            <label for="login" class="form-label">Login</label>
            <input type="text" class="form-control" id="login" name="login"
                   value="<?= htmlspecialchars($usuario->login ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">
                Senha <?= $editando ? '(deixe em branco para manter a atual)' : '' ?>
            </label>
            <input type="password" class="form-control" id="senha" name="senha"
                   <?= $editando ? '' : 'required' ?>>
        </div>

        <div class="mb-3">
            <label for="confirma_senha" class="form-label">Confirma senha</label>
            <input type="password" class="form-control" id="confirma_senha" name="confirma_senha"
                   <?= $editando ? '' : 'required' ?>>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
            <?php if (!empty($usuario->foto)): ?>
                <small class="text-muted d-block mt-2">
                    Foto atual:
                    <img src="uploads/<?= htmlspecialchars($usuario->foto) ?>"
                         alt="Foto atual" style="height:40px;width:40px;object-fit:cover;border-radius:50%;" class="ms-1">
                </small>
            <?php endif; ?>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="index.php?c=usuario" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php include __DIR__ . '/template_rodape.php'; ?>
