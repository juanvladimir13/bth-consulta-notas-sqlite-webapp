<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Models;

use PGDatabase\Postgres;

class MCentralizador
{
    private const TABLE_NAME = 'centralizador_excel';
    private int $id;
    private string $apellidos_nombres;
    private string $ue_origen;
    private string $paralelo_origen;
    private int $ser;
    private int $saber;
    private int $hacer;
    private int $decidir;
    private int $autoevaluacion;
    private int $promedio;
    private string $especialidad;
    private string $curso;
    private string $paralelo;
    private string $docente;

    public function __construct()
    {
        $this->id = 0;
        $this->apellidos_nombres = '';
        $this->ue_origen = '';
        $this->paralelo_origen = '';
        $this->ser = 0;
        $this->saber = 0;
        $this->hacer = 0;
        $this->decidir = 0;
        $this->autoevaluacion = 0;
        $this->promedio = 0;
        $this->especialidad = '';
        $this->curso = '';
        $this->paralelo = '';
        $this->docente = '';
    }

    public function find(string $value, string $column = 'id'): array
    {
        $query = sprintf('SELECT * FROM %s WHERE %s=$1;', self::TABLE_NAME, $column);
        $rows = Postgres::fetchAllParams($query, [$value]);
        return $rows ? $rows[0] : [];
    }

    public function findUECursoParalelo(string $ue, string $curso, string $paralelo): array
    {
        $isTodo = $paralelo == 'TODOS';
        $query = 'SELECT id, apellidos_nombres, especialidad, paralelo, ser, saber, hacer, decidir, autoevaluacion, promedio, docente ';
        $query .= 'FROM centralizador_excel ';
        $query .= 'WHERE ue_origen=$1 and curso=$2 ';
        $query .= $isTodo ? '' : 'and paralelo_origen=$3 ';
        $query .= 'ORDER BY 2;';

        $columnsValue = [$ue, $curso, $paralelo];
        if ($isTodo) {
            $columnsValue = [$ue, $curso];
        }

        $rows = Postgres::fetchAllParams($query, $columnsValue);
        return $rows;
    }

    public function findEspecialidadCursoParalelo(string $especialidad, string $curso, string $paralelo): array
    {
        $query = 'SELECT id, apellidos_nombres, ue_origen, paralelo_origen, ser, saber, hacer, decidir, autoevaluacion, promedio ';
        $query .= 'FROM centralizador_excel ';
        $query .= 'WHERE especialidad=$1 and curso=$2 and paralelo=$3 ';
        $query .= 'ORDER BY 2;';
        $rows = Postgres::fetchAllParams($query, [$especialidad, $curso, $paralelo]);
        return $rows;
    }

    public function findUECursoParaleloGetDocentes(string $ue, string $curso, string $paralelo): array
    {
        $query = 'SELECT distinct(docente) as docente ';
        $query .= 'FROM centralizador_excel ';
        $query .= 'WHERE ue_origen=$1 and curso=$2 and paralelo_origen=$3 ';
        $query .= 'order by 1 ASC;';
        $rows = Postgres::fetchAllParams($query, [$ue, $curso, $paralelo]);
        return $rows;
    }
}
