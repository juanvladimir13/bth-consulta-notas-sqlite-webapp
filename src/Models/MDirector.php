<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace App\Models;

use PGDatabase\Postgres;

class MDirector
{
    private const TABLE_NAME = 'director';
    private int $id;

    public function __construct()
    {
        $this->id = 0;
    }

    public function findByCarnetRdaSie(string $carnet, string $rda, string $sie): array
    {
        $query = 'select ue ';
        $query .= 'from director d ';
        $query .= 'where d.carnet=$1 and d.rda=$2 and d.sie=$3;';

        $rows = Postgres::fetchAllParams($query, [$carnet, $rda, $sie]);
        return $rows ? $rows[0] : [];
    }
}
