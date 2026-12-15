<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

function selecionar_usuarios()
{
    global $link;

    $sql = 'SELECT codigo, nome, interesses, login, senha, foto FROM usuario ORDER BY nome';
    $resultado = $link->query($sql);

    $usuarios = [];
    while ($usuario = $resultado->fetch_object('Usuario')) {
        $usuarios[] = $usuario;
    }

    return $usuarios;
}

function selecionar_usuario_por_id($codigo)
{
    global $link;

    $comando = $link->prepare('SELECT * FROM usuario WHERE codigo = ?');
    $comando->bind_param('i', $codigo);
    $comando->execute();

    $resultado = $comando->get_result();

    return $resultado->fetch_object('Usuario');
}

function existe_login_usuario($login, $codigo = null)
{
    global $link;

    if ($codigo) {
        $comando = $link->prepare('SELECT * FROM usuario WHERE login = ? AND codigo <> ?');
        $comando->bind_param('si', $login, $codigo);
    } else {
        $comando = $link->prepare('SELECT * FROM usuario WHERE login = ?');
        $comando->bind_param('s', $login);
    }

    $comando->execute();
    $resultado = $comando->get_result();

    return $resultado->num_rows > 0;
}

function inserir_usuario($nome, $interesses, $login, $senha, $foto = null)
{
    global $link;

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    $comando = $link->prepare(
        'INSERT INTO usuario (nome, interesses, login, senha, foto) VALUES (?, ?, ?, ?, ?)'
    );
    $comando->bind_param('sssss', $nome, $interesses, $login, $senha_hash, $foto);

    return $comando->execute();
}

function atualizar_usuario($codigo, $nome, $interesses, $login, $senha, $foto = null)
{
    global $link;

    if (!empty($senha)) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $comando = $link->prepare(
            'UPDATE usuario SET nome = ?, interesses = ?, login = ?, senha = ?, foto = ? WHERE codigo = ?'
        );
        $comando->bind_param('sssssi', $nome, $interesses, $login, $senha_hash, $foto, $codigo);
    } else {
        $comando = $link->prepare(
            'UPDATE usuario SET nome = ?, interesses = ?, login = ?, foto = ? WHERE codigo = ?'
        );
        $comando->bind_param('ssssi', $nome, $interesses, $login, $foto, $codigo);
    }

    return $comando->execute();
}

function excluir_usuario($codigo)
{
    global $link;

    $comando = $link->prepare('DELETE FROM usuario WHERE codigo = ?');
    $comando->bind_param('i', $codigo);

    return $comando->execute();
}

function selecionar_usuario_por_login($login)
{
    global $link;

    $comando = $link->prepare('SELECT * FROM usuario WHERE login = ?');
    $comando->bind_param('s', $login);
    $comando->execute();

    $resultado = $comando->get_result();

    return $resultado->fetch_object('Usuario');
}

function autenticar_usuario($login, $senha)
{
    $usuario = selecionar_usuario_por_login($login);

    if ($usuario && password_verify($senha, $usuario->senha)) {
        return $usuario;
    }

    return null;
}

function selecionar_usuarios_por_nome($busca)
{
    global $link;

    $like = '%' . $busca . '%';

    $comando = $link->prepare(
        'SELECT codigo, nome, interesses, login, senha, foto FROM usuario
         WHERE nome LIKE ? OR login LIKE ?
         ORDER BY nome'
    );
    $comando->bind_param('ss', $like, $like);
    $comando->execute();

    $resultado = $comando->get_result();

    $usuarios = [];
    while ($usuario = $resultado->fetch_object('Usuario')) {
        $usuarios[] = $usuario;
    }

    return $usuarios;
}

function selecionar_usuarios_por_interesse($interesse)
{
    global $link;

    $like = '%' . $interesse . '%';

    $comando = $link->prepare(
        'SELECT codigo, nome, interesses, login, senha, foto FROM usuario
         WHERE interesses LIKE ?
         ORDER BY nome'
    );
    $comando->bind_param('s', $like);
    $comando->execute();

    $resultado = $comando->get_result();

    $usuarios = [];
    while ($usuario = $resultado->fetch_object('Usuario')) {
        $usuarios[] = $usuario;
    }

    return $usuarios;
}
