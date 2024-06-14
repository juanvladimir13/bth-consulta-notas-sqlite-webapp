<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MCentralizador;
use App\Models\MDirector;
use App\Models\MDocente;
use App\Views\VCentralizador;

class CCentralizador
{
    private MCentralizador $model;
    private VCentralizador $view;
    private MDocente $modelDocente;


    public function __construct()
    {
        $this->model = new MCentralizador();
        $this->view = new VCentralizador();
        $this->modelDocente = new MDocente();
    }

    public function showAdministracion(): void
    {
        $this->view->showAdministracion();
    }

    public function showDocente(): void
    {
        $this->view->showDocente();
    }

    public function showDirector(): void
    {
        $this->view->showDirector();
    }

    public function findUECursoParalelo(string $ue, string $curso, string $paralelo): void
    {
        $estudiantes = $this->model->findUECursoParalelo($ue, $curso, $paralelo);
        $docentes = $this->getDocentes($estudiantes);
        $this->view->showDataUECursoParalelo($estudiantes, $docentes, $ue, $curso, $paralelo);
    }

    private function getDocentes(array $estudiantes): array
    {
        $docentes = [];
        foreach ($estudiantes as $estudiante) {
            array_push($docentes, $estudiante['docente']);
        }

        $array_uniques = array_unique($docentes, SORT_STRING);
        asort($array_uniques);
        return $array_uniques;
    }

    public function findEspecialidadCursoParalelo(string $carnet, string $item, string $correo, string $especialidad, string $curso, string $paralelo): void
    {
        $carnetTrimmed = trim($carnet);
        $itemTrimmed = trim($item);
        $correoTrimmed = trim($correo);

        $cursos = $this->modelDocente->findCursoParaleloEspecialidad($carnetTrimmed, $itemTrimmed, $correoTrimmed, $especialidad);
        if (!$this->existeCursoParalelo($cursos, $curso, $paralelo)) {
            $this->view->showDocente($carnetTrimmed, $itemTrimmed, $correoTrimmed, $especialidad, $curso, $paralelo, true);
            return;
        }

        $estudiantes = $this->model->findEspecialidadCursoParalelo($especialidad, $curso, $paralelo);
        $this->view->showDataEspecialidadCurso($estudiantes, $carnetTrimmed, $itemTrimmed, $correoTrimmed, $especialidad, $curso, $paralelo);
    }

    private function existeCursoParalelo(array $cursos, string $curso, string $paralelo): bool
    {
        if (count($cursos) == 0) return false;
        foreach ($cursos as $cursoIndex) {
            if ($cursoIndex['nombre'] == $curso && $cursoIndex['paralelo'] == $paralelo) return true;
        }
        return false;
    }

    public function findCursoParalelo(string $carnet, string $rda, string $sie, string $curso, string $paralelo): void
    {
        $carnetTrimmed = trim($carnet);
        $rdaTrimmed = trim($rda);
        $sieTrimmed = trim($sie);

        $ue = $this->findUnidadEducativa($carnetTrimmed, $rdaTrimmed, $sieTrimmed);
        if ($ue === '') {
            $this->view->showDirector($carnetTrimmed, $rdaTrimmed, $sieTrimmed, '', true);
            return;
        }

        $estudiantes = $this->model->findUECursoParalelo($ue, $curso, $paralelo);
        $docentes = $this->getDocentes($estudiantes);
        $this->view->showDataCursoParalelo($estudiantes, $docentes, $carnetTrimmed, $rdaTrimmed, $sieTrimmed, $ue, $curso, $paralelo);
    }

    private function findUnidadEducativa(string $carnet, string $rda, string $sie): string
    {
        $director = new MDirector();
        $ue = $director->findByCarnetRdaSie($carnet, $rda, $sie);
        return $ue ? $ue['ue'] : '';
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
