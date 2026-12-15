<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

class Usuario
{
    public $codigo;
    public $nome;
    public $interesses;
    public $login;
    public $senha;
    public $foto;
}

function validar_usuario($nome, $interesses, $login, $senha, $confirma_senha, $codigo = null)
{
    $erros = '';

    if (empty($nome)) {
        $erros .= 'O campo nome é obrigatório.<br>';
    }

    if (empty($interesses)) {
        $erros .= 'O campo interesses é obrigatório.<br>';
    }

    if (empty($login)) {
        $erros .= 'O campo login é obrigatório.<br>';
    }

    if (empty($codigo)) {
        if (empty($senha)) {
            $erros .= 'O campo senha é obrigatório.<br>';
        }
        if (empty($confirma_senha)) {
            $erros .= 'O campo confirma senha é obrigatório.<br>';
        }
    }

    if (!empty($senha) && $senha !== $confirma_senha) {
        $erros .= 'O campo senha deve ser igual a confirma senha.<br>';
    }

    if (!empty($login) && existe_login_usuario($login, $codigo)) {
        $erros .= 'Já existe um usuário com esse login.<br>';
    }

    return $erros;
}

function opcoes_interesses()
{
    return [
        'Programação',
        'Banco de Dados',
        'Redes',
        'Design',
        'Segurança',
        'Inteligência Artificial',
        'Games',
        'Robótica',
    ];
}
