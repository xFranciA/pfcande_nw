<?php

namespace Dao\Store;

use Dao\Table;

const STORE_CATEGORIAS_SELECT_ALL = "SELECT * FROM categories ORDER BY catId;";
const STORE_CATEGORIAS_SELECT_BY_ID = "SELECT * FROM categories WHERE catId = :catId;";

class Categorias extends Table
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }

    public static function getAll(): array
    {
        return self::obtenerRegistros(STORE_CATEGORIAS_SELECT_ALL);
    }

    public static function getById(int $catId)
    {
        return self::obtenerUnRegistro(STORE_CATEGORIAS_SELECT_BY_ID, ["catId" => $catId]);
    }
}
