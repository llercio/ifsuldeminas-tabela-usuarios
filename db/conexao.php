<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

$servidor = 'localhost';
$usuario_db = 'root';
$senha_db = '';
$nome_db = 'pratiques_usuarios';

$link = new mysqli($servidor, $usuario_db, $senha_db, $nome_db);

if ($link->connect_error) {
    die('Erro ao conectar no banco de dados: ' . $link->connect_error);
}

$link->set_charset('utf8mb4');
