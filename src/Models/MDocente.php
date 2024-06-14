<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Models;

use PGDatabase\Postgres;

class MDocente
{
    private const TABLE_NAME = 'docente';
    private int $id;

    public function __construct()
    {
        $this->id = 0;
    }

    public function findCursoParaleloEspecialidad(string $carnet, string $item, string $correo, string $especialidad): array
    {
        $query = 'SELECT c.nombre, c.paralelo ';
        $query .= 'FROM docente d, docente_curso dc, curso c, especialidad e ';
        $query .= 'WHERE d.id = dc.docente_id and dc.curso_id=c.id and d.especialidad_id = e.id and ';
        $query .= 'd.carnet=$1 and d.item=$2 and d.correo=$3 and e.nombre=$4;';

        $rows = Postgres::fetchAllParams($query, [$carnet, $item, $correo, $especialidad]);
        return $rows;
    }
}
