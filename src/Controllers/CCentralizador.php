<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MCentralizador;
use App\Views\VCentralizador;

class CCentralizador
{
    private MCentralizador $model;
    private VCentralizador $view;


    public function __construct()
    {
        $this->model = new MCentralizador();
        $this->view = new VCentralizador();
    }

    public function showBusqueda(): void
    {
        $this->view->showBusqueda();
    }

    public function findByRegistro(string $registro, string $especialidad): void
    {
        $row = $this->model->find($registro, 'registro');
        $this->view->showNotas($row);

    }
}
