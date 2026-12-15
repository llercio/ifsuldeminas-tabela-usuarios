<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

require_once __DIR__ . '/../model/usuario.php';
require_once __DIR__ . '/../dao/usuario_dao.php';

function listar()
{
    $usuarios = selecionar_usuarios();
    include __DIR__ . '/../view/usuario_lista.php';
}

function cards()
{
    $usuarios = selecionar_usuarios();
    include __DIR__ . '/../view/usuario_cards.php';
}

function adicionar()
{
    $usuario = new Usuario();
    $erros = '';
    include __DIR__ . '/../view/formulario_usuario.php';
}

function editar()
{
    $usuario = null;

    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $usuario = selecionar_usuario_por_id((int) $_GET['id']);
    }

    if (!$usuario) {
        $usuario = new Usuario();
    }

    $erros = '';
    include __DIR__ . '/../view/formulario_usuario.php';
}

function salvar()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?c=usuario');
        exit;
    }

    $dados = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

    $codigo = (isset($dados['codigo']) && is_numeric($dados['codigo']) && $dados['codigo'] > 0)
        ? (int) $dados['codigo']
        : null;
    $nome = trim($dados['nome'] ?? '');
    $login = trim($dados['login'] ?? '');
    $senha = $dados['senha'] ?? '';
    $confirma = $dados['confirma_senha'] ?? '';

    $interesses = (isset($_POST['interesses']) && is_array($_POST['interesses']))
        ? implode(', ', array_map('trim', $_POST['interesses']))
        : '';

    $erros = validar_usuario($nome, $interesses, $login, $senha, $confirma, $codigo);

    $foto_nova = salvar_foto($_FILES['foto'] ?? []);
    if ($foto_nova === false) {
        $erros .= 'Foto inválida. Use JPG, PNG, GIF ou WEBP com até 2 MB.<br>';
        $foto_nova = null;
    }

    if (!empty($erros)) {
        $usuario = new Usuario();
        $usuario->codigo = $codigo;
        $usuario->nome = $nome;
        $usuario->interesses = $interesses;
        $usuario->login = $login;
        $usuario->foto = $codigo ? (selecionar_usuario_por_id($codigo)->foto ?? null) : null;

        echo $erros;
        include __DIR__ . '/../view/formulario_usuario.php';
        die();
    }

    if ($codigo) {
        if ($foto_nova === null) {
            $atual = selecionar_usuario_por_id($codigo);
            $foto_nova = $atual ? $atual->foto : null;
        }
        atualizar_usuario($codigo, $nome, $interesses, $login, $senha, $foto_nova);
    } else {
        inserir_usuario($nome, $interesses, $login, $senha, $foto_nova);
    }

    header('Location: index.php?c=usuario');
    exit;
}

function excluir()
{
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        excluir_usuario((int) $_GET['id']);
    }

    header('Location: index.php?c=usuario');
    exit;
}

function pesquisar()
{
    $busca = trim($_POST['pesquisar'] ?? '');

    if ($busca === '') {
        listar();
        return;
    }

    $usuarios = selecionar_usuarios_por_nome($busca);
    $termo_busca = $busca;

    include __DIR__ . '/../view/usuario_lista.php';
}

function interesse()
{
    $interesse = trim($_GET['interesse'] ?? '');

    if ($interesse === '') {
        listar();
        return;
    }

    $usuarios = selecionar_usuarios_por_interesse($interesse);
    $filtro_interesse = $interesse;

    include __DIR__ . '/../view/usuario_lista.php';
}

function detalhes()
{
    $usuario = null;

    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $usuario = selecionar_usuario_por_id((int) $_GET['id']);
    }

    if (!$usuario) {
        header('Location: index.php?c=usuario');
        exit;
    }

    include __DIR__ . '/../view/usuario_detalhes.php';
}

function salvar_foto($arquivo)
{
    if (empty($arquivo) || !isset($arquivo['error']) || $arquivo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $extensoes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoes, true)) {
        return false;
    }

    if ($arquivo['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $pasta = __DIR__ . '/../uploads/';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    $nome_arquivo = uniqid('foto_') . '.' . $extensao;

    if (!move_uploaded_file($arquivo['tmp_name'], $pasta . $nome_arquivo)) {
        return false;
    }

    return $nome_arquivo;
}
