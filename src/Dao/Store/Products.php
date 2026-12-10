<?php

namespace Dao\Store;

use Dao\Table;

const STORE_PRODUCTS_SELECT_ALL = "SELECT p.productId, p.catId, c.catName, p.productName, p.productDsc, p.productPrice, CONCAT('index.php?page=Catalogo_Imagen&productId=', p.productId, '&v=', COALESCE(LENGTH(p.productImg), 0)) as productImgUrl, p.productStock, p.productStatus FROM products p inner join categories c on p.catId = c.catId ORDER BY p.productId;";
const STORE_PRODUCTS_SELECT_BY_ID = "SELECT p.productId, p.catId, p.productName, p.productDsc, p.productPrice, CONCAT('index.php?page=Catalogo_Imagen&productId=', p.productId, '&v=', COALESCE(LENGTH(p.productImg), 0)) as productImgUrl, p.productStock, p.productStatus FROM products p where p.productId = :productId;";
const STORE_PRODUCTS_SELECT_IMAGEN = "SELECT productImg, productImgType FROM products where productId = :productId;";
const STORE_PRODUCTS_INSERT = "insert into products (catId, productName, productDsc, productPrice, productImg, productImgType, productStock, productStatus) values (:catId, :productName, :productDsc, :productPrice, UNHEX(:productImg), :productImgType, :productStock, :productStatus);";
const STORE_PRODUCTS_UPDATE = "update products set catId = :catId, productName = :productName, productDsc = :productDsc, productPrice = :productPrice, productStock = :productStock, productStatus = :productStatus where productId = :productId;";
const STORE_PRODUCTS_UPDATE_IMAGEN = "update products set productImg = UNHEX(:productImg), productImgType = :productImgType where productId = :productId;";

const STORE_PRODUCTS_DELETE = "update products set productStatus = 'INA' where productId = :productId;";
const STORE_PRODUCTS_DESCONTAR = "update products set productStock = productStock - :cantidad where productId = :productId and productStock >= :cantidad2;";

class Products extends Table
{
    private function __construct()
    {
        throw new \Exception('Not implemented');
    }
    private function __clone()
    {
        throw new \Exception('Not implemented');
    }

    public static function getAll(): array
    {
        return self::obtenerRegistros(
            STORE_PRODUCTS_SELECT_ALL
        );
    }
    public static function getById(int $productId)
    {
        return self::obtenerUnRegistro(
            STORE_PRODUCTS_SELECT_BY_ID,
            [
                "productId" => $productId
            ]
        );
    }
    public static function new(
        int $catId,
        string $productName,
        string $productDsc,
        float $productPrice,
        string $productImg,
        string $productImgType,
        int $productStock,
        string $productStatus
    ) {
        return self::executeNonQuery(
            STORE_PRODUCTS_INSERT,
            [
                "catId" => $catId,
                "productName" => $productName,
                "productDsc" => $productDsc,
                "productPrice" => $productPrice,
                "productImg" => bin2hex($productImg),
                "productImgType" => $productImgType,
                "productStock" => $productStock,
                "productStatus" => $productStatus
            ]
        );
    }

    public static function update(
        int $catId,
        string $productName,
        string $productDsc,
        float $productPrice,
        int $productStock,
        string $productStatus,
        int $productId
    ) {
        return self::executeNonQuery(
            STORE_PRODUCTS_UPDATE,
            [
                "catId" => $catId,
                "productName" => $productName,
                "productDsc" => $productDsc,
                "productPrice" => $productPrice,
                "productStock" => $productStock,
                "productStatus" => $productStatus,
                "productId" => $productId
            ]
        );
    }

    public static function updateImagen(int $productId, string $productImg, string $productImgType)
    {
        return self::executeNonQuery(
            STORE_PRODUCTS_UPDATE_IMAGEN,
            [
                "productImg" => bin2hex($productImg),
                "productImgType" => $productImgType,
                "productId" => $productId
            ]
        );
    }

    public static function getImagen(int $productId)
    {
        return self::obtenerUnRegistro(STORE_PRODUCTS_SELECT_IMAGEN, ["productId" => $productId]);
    }

    public static function descontarInventario(int $productId, int $cantidad, &$conn = null): bool
    {
        $conn = $conn ?? self::getConn();
        $query = $conn->prepare(STORE_PRODUCTS_DESCONTAR);
        $query->execute(["cantidad" => $cantidad, "cantidad2" => $cantidad, "productId" => $productId]);
        return $query->rowCount() > 0;
    }

    public static function delete(int $productId)
    {
        return self::executeNonQuery(
            STORE_PRODUCTS_DELETE,
            [
                "productId" => $productId
            ]
        );
    }
}
