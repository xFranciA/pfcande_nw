<?php

namespace Dao\Store;

use Dao\Table;
use Utilities\Cart\CartFns;

class Catalogo extends Table
{
    const ORDENES = [
        "recientes" => "p.productId DESC",
        "precio_asc" => "p.productPrice ASC, p.productName ASC",
        "precio_desc" => "p.productPrice DESC, p.productName ASC",
        "nombre" => "p.productName ASC"
    ];

    private static function filtros(string $texto, int $catId, array &$params): string
    {
        $where = " WHERE p.productStatus = 'ACT' and c.catStatus = 'ACT' ";
        if ($texto !== "") {
            $where .= " and (p.productName like :texto or p.productDsc like :texto2) ";
            $params["texto"] = "%" . $texto . "%";
            $params["texto2"] = "%" . $texto . "%";
        }
        if ($catId > 0) {
            $where .= " and p.catId = :catId ";
            $params["catId"] = $catId;
        }
        return $where;
    }

    public static function buscar(
        string $texto,
        int $catId,
        string $orden,
        int $pagina,
        int $porPagina
    ): array {
        $params = [
            "deltaAuth" => CartFns::getAuthTimeDelta(),
            "deltaAnon" => CartFns::getUnAuthTimeDelta()
        ];
        $orderBy = self::ORDENES[$orden] ?? self::ORDENES["recientes"];
        $offset = max(0, ($pagina - 1) * $porPagina);
        $sqlstr = "SELECT p.productId, p.productName, p.productDsc, p.productPrice,
            CONCAT('index.php?page=Catalogo_Imagen&productId=', p.productId, '&v=', COALESCE(LENGTH(p.productImg), 0)) as productImgUrl, p.productStock, c.catId, c.catName,
            (p.productStock
              - COALESCE((select sum(ca.crrctd) from carretilla ca where ca.productId = p.productId
                    and TIMESTAMPDIFF(SECOND, ca.crrfching, now()) <= :deltaAuth), 0)
              - COALESCE((select sum(cn.crrctd) from carretillaanon cn where cn.productId = p.productId
                    and TIMESTAMPDIFF(SECOND, cn.crrfching, now()) <= :deltaAnon), 0)
            ) as productAvailable
            FROM products p inner join categories c on p.catId = c.catId"
            . self::filtros($texto, $catId, $params)
            . " ORDER BY " . $orderBy
            . sprintf(" LIMIT %d, %d;", $offset, $porPagina);
        return self::obtenerRegistros($sqlstr, $params);
    }

    public static function contar(string $texto, int $catId): int
    {
        $params = [];
        $sqlstr = "SELECT count(*) as total FROM products p inner join categories c on p.catId = c.catId"
            . self::filtros($texto, $catId, $params) . ";";
        $row = self::obtenerUnRegistro($sqlstr, $params);
        return $row ? intval($row["total"]) : 0;
    }

    public static function getCategoriasActivas(): array
    {
        return self::obtenerRegistros(
            "SELECT c.catId, c.catName, c.catDsc,
                (select count(*) from products p where p.catId = c.catId and p.productStatus = 'ACT') as productos
             FROM categories c WHERE c.catStatus = 'ACT' ORDER BY c.catId;"
        );
    }

    public static function getDestacados(int $cantidad): array
    {
        return self::buscar("", 0, "recientes", 1, $cantidad);
    }

    private function __construct()
    {
    }
}
