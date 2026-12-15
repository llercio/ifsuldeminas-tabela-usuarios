<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

require_once __DIR__ . '/../dao/usuario_dao.php';

function index()
{
    if (isset($_SESSION['usuario'])) {
        header('Location: index.php?c=usuario');
        exit;
    }

    $erros = '';
    include __DIR__ . '/../view/formulario_login.php';
}

function login()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?c=login');
        exit;
    }

    $dados = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);
    $login = trim($dados['login'] ?? '');
    $senha = $dados['senha'] ?? '';

    $usuario = autenticar_usuario($login, $senha);

    if ($usuario === null) {
        $erros = 'Usuário ou senha inválidos.';
        include __DIR__ . '/../view/formulario_login.php';
        return;
    }

    $_SESSION['usuario'] = $usuario;

    header('Location: index.php?c=usuario');
    exit;
}

function logout()
{
    unset($_SESSION['usuario']);
    session_destroy();

    header('Location: index.php?c=login');
    exit;
}
