<?php

namespace Utilities\Catalogo;

use Utilities\Html;

class CatalogoFns
{
    public static function prepararProducto(array $producto): array
    {
        $disponible = max(0, intval($producto["productAvailable"] ?? $producto["productStock"] ?? 0));
        $row = Html::escapeRow($producto);
        $descripcion = $producto["productDsc"] ?? "";
        $row["productDscShort"] = Html::e(
            mb_strlen($descripcion) > 90 ? mb_substr($descripcion, 0, 87) . "…" : $descripcion
        );
        $row["precioFmt"] = Html::money($producto["productPrice"] ?? 0);
        $row["disponible"] = $disponible;
        $row["agotado"] = $disponible <= 0;
        if ($disponible <= 0) {
            $row["stockLabel"] = "Agotado";
        } elseif ($disponible <= 5) {
            $row["stockLabel"] = sprintf("¡Quedan %d!", $disponible);
        } else {
            $row["stockLabel"] = "Disponible";
        }
        $row["maxCantidad"] = min($disponible, \Utilities\Cart\CartFns::MAX_POR_LINEA);
        return $row;
    }

    public static function prepararProductos(array $productos): array
    {
        $result = [];
        foreach ($productos as $producto) {
            $result[] = self::prepararProducto($producto);
        }
        return $result;
    }

    private function __construct()
    {
    }
}
