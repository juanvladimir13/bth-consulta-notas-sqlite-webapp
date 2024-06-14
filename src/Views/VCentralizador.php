<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Views;

class VCentralizador
{

    public function showAdministracion(bool $error = false): void
    {
        $estudiantes = [];
        $docentes = [];
        $ue = '';
        $curso = '';
        $paralelo = '';
        $btnLoad = false;
        $content = './templates/administracion.html';
        include './templates/base.html';
    }

    public function showDataUECursoParalelo(array $estudiantes, array $docentes, string $ue, string $curso, string $paralelo, bool $error = false): void
    {
        $title = $curso . ' ' . $paralelo . ' - U.E. ' . $ue;
        $btnLoad = true;
        $content = './templates/administracion.html';
        include './templates/base.html';
    }

    public function showDocente(string $carnet = '', string $item = '', string $correo = '', string $especialidad = '', string $curso = '', string $paralelo = '', bool $error = false): void
    {
        $estudiantes = [];
        $btnLoad = false;
        $content = './templates/docente.html';
        include './templates/base.html';
    }

    public function showDataEspecialidadCurso(array $estudiantes, string $carnet, string $item, string $correo, string $especialidad, string $curso, string $paralelo, bool $error = false): void
    {
        $title = $curso . ' ' . $paralelo . ' - ' . $especialidad;
        $btnLoad = true;
        $content = './templates/docente.html';
        include './templates/base.html';
    }

    public function showDirector(string $carnet = '', string $rda = '', string $sie = '', string $ue = '', bool $error = false): void
    {
        $curso = '';
        $paralelo = '';
        $estudiantes = [];
        $docentes = [];
        $btnLoad = false;
        $title = $curso . ' ' . $paralelo . ' - U.E. ' . $ue;
        $title = strlen($title) == 9 ? 'DTI - BTH SAN JULIAN' : '';
        $content = './templates/director.html';
        include './templates/base.html';
    }

    public function showDataCursoParalelo(array $estudiantes, array $docentes, string $carnet, string $rda, string $sie, string $ue, string $curso, string $paralelo, bool $error = false)
    {
        $btnLoad = true;
        $title = $curso . ' ' . $paralelo . ' - U.E. ' . $ue;
        $content = './templates/director.html';
        include './templates/base.html';
    }

    public function showBusqueda(): void
    {
        $title = 'Sistema de notas BTH San Julian';
        $content = './templates/busqueda.html';
        include './templates/cecam.html';
    }

    public function showNotas(array $row): void
    {
        $title = 'Centralizador de notas';
        $content = './templates/notas.html';
        include './templates/cecam.html';
    }
}
