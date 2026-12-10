<?php

namespace Dao\Cart;

use Utilities\Cart\CartFns;

class Cart extends \Dao\Table
{
    private static function sqlReservado(string $alias = "p", string $excluirAuth = "", string $excluirAnon = ""): string
    {
        return "(COALESCE((select sum(ca.crrctd) from carretilla ca
                    where ca.productId = $alias.productId
                    and TIMESTAMPDIFF(SECOND, ca.crrfching, now()) <= :deltaAuth $excluirAuth), 0)
               + COALESCE((select sum(cn.crrctd) from carretillaanon cn
                    where cn.productId = $alias.productId
                    and TIMESTAMPDIFF(SECOND, cn.crrfching, now()) <= :deltaAnon $excluirAnon), 0))";
    }

    private static function deltas(): array
    {
        return [
            "deltaAuth" => CartFns::getAuthTimeDelta(),
            "deltaAnon" => CartFns::getUnAuthTimeDelta()
        ];
    }

    public static function getProductoDisponible(int $productId)
    {
        $sqlstr = "SELECT p.productId, p.catId, p.productName, p.productDsc, p.productPrice, CONCAT('index.php?page=Catalogo_Imagen&productId=', p.productId, '&v=', COALESCE(LENGTH(p.productImg), 0)) as productImgUrl, p.productStock, p.productStatus, c.catName,
            (p.productStock - " . self::sqlReservado() . ") as productAvailable
            FROM products p inner join categories c on p.catId = c.catId
            WHERE p.productStatus = 'ACT' and c.catStatus = 'ACT' and p.productId = :productId;";
        return self::obtenerUnRegistro(
            $sqlstr,
            array_merge(self::deltas(), ["productId" => $productId])
        );
    }

    public static function getDisponibleExcluyendo(int $productId, int $usercod, string $anoncod): int
    {
        $sqlstr = "SELECT (p.productStock - " . self::sqlReservado(
            "p",
            "and ca.usercod <> :usercod",
            "and cn.anoncod <> :anoncod"
        ) . ") as disponible
            FROM products p WHERE p.productId = :productId and p.productStatus = 'ACT';";
        $row = self::obtenerUnRegistro(
            $sqlstr,
            array_merge(
                self::deltas(),
                ["productId" => $productId, "usercod" => $usercod, "anoncod" => $anoncod]
            )
        );
        return $row ? max(0, intval($row["disponible"])) : 0;
    }

    public static function getAuthCart(int $usercod): array
    {
        $sqlstr = "SELECT a.productId, a.crrctd, a.crrprc, a.crrfching,
            b.productName, CONCAT('index.php?page=Catalogo_Imagen&productId=', b.productId, '&v=', COALESCE(LENGTH(b.productImg), 0)) as productImgUrl, b.productStatus, b.productPrice
            FROM carretilla a inner join products b on a.productId = b.productId
            WHERE a.usercod = :usercod order by a.crrfching;";
        return self::obtenerRegistros($sqlstr, ["usercod" => $usercod]);
    }

    public static function addToAuthCart(int $usercod, int $productId, int $cantidad, float $precio)
    {
        $sqlstr = "INSERT INTO carretilla (usercod, productId, crrctd, crrprc, crrfching)
            VALUES (:usercod, :productId, :crrctd, :crrprc, now())
            ON DUPLICATE KEY UPDATE crrctd = crrctd + VALUES(crrctd), crrprc = VALUES(crrprc), crrfching = now();";
        return self::executeNonQuery(
            $sqlstr,
            ["usercod" => $usercod, "productId" => $productId, "crrctd" => $cantidad, "crrprc" => $precio]
        );
    }

    public static function setAuthCartQty(int $usercod, int $productId, int $cantidad, float $precio)
    {
        $sqlstr = "UPDATE carretilla set crrctd = :crrctd, crrprc = :crrprc, crrfching = now()
            WHERE usercod = :usercod and productId = :productId;";
        return self::executeNonQuery(
            $sqlstr,
            ["usercod" => $usercod, "productId" => $productId, "crrctd" => $cantidad, "crrprc" => $precio]
        );
    }

    public static function removeFromAuthCart(int $usercod, int $productId)
    {
        return self::executeNonQuery(
            "DELETE FROM carretilla WHERE usercod = :usercod and productId = :productId;",
            ["usercod" => $usercod, "productId" => $productId]
        );
    }

    public static function getAnonCart(string $anoncod): array
    {
        $sqlstr = "SELECT a.productId, a.crrctd, a.crrprc, a.crrfching,
            b.productName, CONCAT('index.php?page=Catalogo_Imagen&productId=', b.productId, '&v=', COALESCE(LENGTH(b.productImg), 0)) as productImgUrl, b.productStatus, b.productPrice
            FROM carretillaanon a inner join products b on a.productId = b.productId
            WHERE a.anoncod = :anoncod order by a.crrfching;";
        return self::obtenerRegistros($sqlstr, ["anoncod" => $anoncod]);
    }

    public static function addToAnonCart(string $anoncod, int $productId, int $cantidad, float $precio)
    {
        $sqlstr = "INSERT INTO carretillaanon (anoncod, productId, crrctd, crrprc, crrfching)
            VALUES (:anoncod, :productId, :crrctd, :crrprc, now())
            ON DUPLICATE KEY UPDATE crrctd = crrctd + VALUES(crrctd), crrprc = VALUES(crrprc), crrfching = now();";
        return self::executeNonQuery(
            $sqlstr,
            ["anoncod" => $anoncod, "productId" => $productId, "crrctd" => $cantidad, "crrprc" => $precio]
        );
    }

    public static function setAnonCartQty(string $anoncod, int $productId, int $cantidad, float $precio)
    {
        $sqlstr = "UPDATE carretillaanon set crrctd = :crrctd, crrprc = :crrprc, crrfching = now()
            WHERE anoncod = :anoncod and productId = :productId;";
        return self::executeNonQuery(
            $sqlstr,
            ["anoncod" => $anoncod, "productId" => $productId, "crrctd" => $cantidad, "crrprc" => $precio]
        );
    }

    public static function removeFromAnonCart(string $anoncod, int $productId)
    {
        return self::executeNonQuery(
            "DELETE FROM carretillaanon WHERE anoncod = :anoncod and productId = :productId;",
            ["anoncod" => $anoncod, "productId" => $productId]
        );
    }

    public static function moverCarretillaAnonima(string $anoncod, int $usercod)
    {
        $lineas = self::getAnonCart($anoncod);
        foreach ($lineas as $linea) {
            self::addToAuthCart(
                $usercod,
                intval($linea["productId"]),
                intval($linea["crrctd"]),
                floatval($linea["crrprc"])
            );
        }
        return self::executeNonQuery(
            "DELETE FROM carretillaanon WHERE anoncod = :anoncod;",
            ["anoncod" => $anoncod]
        );
    }

    public static function contarArticulos(int $usercod, string $anoncod): int
    {
        if ($usercod > 0) {
            $row = self::obtenerUnRegistro(
                "SELECT COALESCE(sum(crrctd),0) as articulos FROM carretilla WHERE usercod = :usercod;",
                ["usercod" => $usercod]
            );
        } else {
            $row = self::obtenerUnRegistro(
                "SELECT COALESCE(sum(crrctd),0) as articulos FROM carretillaanon WHERE anoncod = :anoncod;",
                ["anoncod" => $anoncod]
            );
        }
        return $row ? intval($row["articulos"]) : 0;
    }
}
