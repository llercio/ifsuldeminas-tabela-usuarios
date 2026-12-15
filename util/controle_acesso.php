<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?c=login');
    exit;
}
