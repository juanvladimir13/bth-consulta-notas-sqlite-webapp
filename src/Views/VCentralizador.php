<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Views;

class VCentralizador
{
    public function showBusqueda(): void
    {
        $title = 'Sistema de notas BTH San Julian';
        $content = '../templates/busqueda.html';
        include '../templates/cecam.html';
    }

    public function showNotas(array $row): void
    {
        $title = 'Centralizador de notas';
        $content = '../templates/notas.html';
        include '../templates/cecam.html';
    }
}
