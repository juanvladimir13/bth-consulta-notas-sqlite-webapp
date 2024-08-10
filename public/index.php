<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

require '../vendor/autoload.php';

use App\Controllers\CCentralizador;

$uri = $_SERVER['REQUEST_URI'] ?? '';

$controller = new CCentralizador();

if ($uri == '' || $uri == '/') {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showBusqueda();
    }
}

if ($uri === '/notas' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $especialidad = $_POST['especialidad'] ?? '';
    $registro = $_POST['registro'] ?? '';

    $controller->findByRegistro($registro, $especialidad);
}

if (($uri === '/notas' && $_SERVER['REQUEST_METHOD'] === 'GET') ||
    (($uri == '' || $uri == '/') && $_SERVER['REQUEST_METHOD'] === 'POST')) {
    header('Location: /');
}
