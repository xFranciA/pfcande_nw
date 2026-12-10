<?php
namespace Utilities\Cart;

use Dao\Cart\Cart;
use Utilities\Security;

class CartFns {
    const MAX_POR_LINEA = 50;

    public static function getAuthTimeDelta()
    {
        return 21600;
    }

    public static function getUnAuthTimeDelta()
    {
        return 600 ;
    }

    public static function getAnnonCartCode(): string
    {
        if (!isset($_SESSION["annonCartCode"])) {
            $_SESSION["annonCartCode"] = hash("sha256", session_id() . bin2hex(random_bytes(16)));
        }
        return $_SESSION["annonCartCode"];
    }

    private static function owner(): array
    {
        $usercod = intval(Security::getUserId());
        return [$usercod, $usercod > 0 ? "" : self::getAnnonCartCode()];
    }

    private static function getLinea(int $productId)
    {
        foreach (self::getLineasCrudas() as $linea) {
            if (intval($linea["productId"]) === $productId) {
                return $linea;
            }
        }
        return null;
    }

    private static function getLineasCrudas(): array
    {
        [$usercod, $anoncod] = self::owner();
        return $usercod > 0 ? Cart::getAuthCart($usercod) : Cart::getAnonCart($anoncod);
    }

    private static function guardarCantidad(int $productId, int $cantidad, float $precio)
    {
        [$usercod, $anoncod] = self::owner();
        if ($usercod > 0) {
            return Cart::setAuthCartQty($usercod, $productId, $cantidad, $precio);
        }
        return Cart::setAnonCartQty($anoncod, $productId, $cantidad, $precio);
    }

    public static function eliminar(int $productId)
    {
        [$usercod, $anoncod] = self::owner();
        if ($usercod > 0) {
            return Cart::removeFromAuthCart($usercod, $productId);
        }
        return Cart::removeFromAnonCart($anoncod, $productId);
    }

    public static function agregar(int $productId, int $cantidad): string
    {
        if ($cantidad < 1) {
            return "La cantidad debe ser mayor a cero.";
        }
        $producto = Cart::getProductoDisponible($productId);
        if (!$producto) {
            return "El producto no está disponible.";
        }
        [$usercod, $anoncod] = self::owner();
        $linea = self::getLinea($productId);
        $enCarretilla = $linea ? intval($linea["crrctd"]) : 0;
        $nuevaCantidad = $enCarretilla + $cantidad;
        if ($nuevaCantidad > self::MAX_POR_LINEA) {
            return sprintf("Máximo %d unidades por producto en línea. Para pedidos mayores contáctenos.", self::MAX_POR_LINEA);
        }
        $disponible = Cart::getDisponibleExcluyendo($productId, $usercod, $anoncod);
        if ($nuevaCantidad > $disponible) {
            return $disponible > 0
                ? sprintf("Solo hay %d disponibles de %s.", $disponible, $producto["productName"])
                : sprintf("%s está agotado por el momento.", $producto["productName"]);
        }
        if ($usercod > 0) {
            Cart::addToAuthCart($usercod, $productId, $cantidad, floatval($producto["productPrice"]));
        } else {
            Cart::addToAnonCart($anoncod, $productId, $cantidad, floatval($producto["productPrice"]));
        }
        return "";
    }

    public static function actualizar(int $productId, int $cantidad): string
    {
        $linea = self::getLinea($productId);
        if (!$linea) {
            return "El producto no está en su carretilla.";
        }
        if ($cantidad <= 0) {
            self::eliminar($productId);
            return "";
        }
        if ($cantidad > self::MAX_POR_LINEA) {
            return sprintf("Máximo %d unidades por producto en línea.", self::MAX_POR_LINEA);
        }
        [$usercod, $anoncod] = self::owner();
        $disponible = Cart::getDisponibleExcluyendo($productId, $usercod, $anoncod);
        if ($cantidad > $disponible) {
            return sprintf("Solo hay %d disponibles de %s.", $disponible, $linea["productName"]);
        }
        self::guardarCantidad($productId, $cantidad, floatval($linea["productPrice"]));
        return "";
    }

    public static function getCarretilla(): array
    {
        [$usercod, $anoncod] = self::owner();
        $avisos = [];
        foreach (self::getLineasCrudas() as $linea) {
            $productId = intval($linea["productId"]);
            $disponible = $linea["productStatus"] === "ACT"
                ? Cart::getDisponibleExcluyendo($productId, $usercod, $anoncod)
                : 0;
            if ($disponible <= 0) {
                self::eliminar($productId);
                $avisos[] = sprintf("%s ya no está disponible y se retiró de su carretilla.", $linea["productName"]);
            } elseif ($disponible < intval($linea["crrctd"])) {
                self::guardarCantidad($productId, $disponible, floatval($linea["productPrice"]));
                $avisos[] = sprintf("Solo quedan %d unidades de %s.", $disponible, $linea["productName"]);
            }
        }
        $lineas = self::getLineasCrudas();
        $total = 0;
        $articulos = 0;
        foreach ($lineas as $i => $linea) {
            $lineas[$i]["subtotal"] = round(floatval($linea["crrprc"]) * intval($linea["crrctd"]), 2);
            $total += $lineas[$i]["subtotal"];
            $articulos += intval($linea["crrctd"]);
        }
        return [
            "lineas" => $lineas,
            "avisos" => $avisos,
            "total" => round($total, 2),
            "articulos" => $articulos
        ];
    }

    public static function contarArticulos(): int
    {
        [$usercod, $anoncod] = self::owner();
        return Cart::contarArticulos($usercod, $anoncod);
    }
}

?>
