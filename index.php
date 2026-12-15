<?php
define('CONTROLADOR', true);

require_once __DIR__ . '/model/usuario.php';

session_start();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . '/db/conexao.php';
require_once __DIR__ . '/dao/usuario_dao.php';
require_once __DIR__ . '/controller/usuario_controller.php';
require_once __DIR__ . '/controller/login_controller.php';

$controlador = $_GET['c'] ?? 'login';
$metodo = $_GET['m'] ?? 'index';

switch ($controlador) {
    case 'login':
        switch ($metodo) {
            case 'login':
                login();
                break;
            case 'logout':
                logout();
                break;
            case 'index':
            default:
                index();
                break;
        }
        break;

    case 'usuario':
        require_once __DIR__ . '/util/controle_acesso.php';

        switch ($metodo) {
            case 'adicionar':
                adicionar();
                break;
            case 'editar':
                editar();
                break;
            case 'salvar':
                salvar();
                break;
            case 'excluir':
                excluir();
                break;
            case 'pesquisar':
                pesquisar();
                break;
            case 'interesse':
                interesse();
                break;
            case 'detalhes':
                detalhes();
                break;
            case 'cards':
                cards();
                break;
            case 'listar':
            default:
                listar();
                break;
        }
        break;

    default:
        header('Location: index.php?c=login');
        exit;
}
