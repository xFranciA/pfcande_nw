<?php

namespace Controllers\Cart;

use Controllers\PublicController;
use Utilities\Cart\CartFns;
use Utilities\Html;
use Utilities\Security;
use Utilities\Site;
use Utilities\Xsf;
use Views\Renderer;

const CART_URL = "index.php?page=Cart_Carretilla";

class Carretilla extends PublicController
{
    public function run(): void
    {
        if ($this->isPostBack()) {
            $this->procesarAccion();
        }
        $carretilla = CartFns::getCarretilla();
        $lineas = [];
        foreach ($carretilla["lineas"] as $linea) {
            $row = Html::escapeRow($linea);
            $row["precioFmt"] = Html::money($linea["crrprc"]);
            $row["subtotalFmt"] = Html::money($linea["subtotal"]);
            $lineas[] = $row;
        }
        $avisos = $carretilla["avisos"];
        $viewData = [
            "lineas" => $lineas,
            "hayLineas" => count($lineas) > 0,
            "avisos" => array_map(function ($a) {
                return ["texto" => Html::e($a)];
            }, $avisos),
            "hayAvisos" => count($avisos) > 0,
            "totalFmt" => Html::money($carretilla["total"]),
            "articulos" => $carretilla["articulos"],
            "isLogged" => Security::isLogged(),
            "minutosReserva" => intval((Security::isLogged() ? CartFns::getAuthTimeDelta() : CartFns::getUnAuthTimeDelta()) / 60),
            "cartToken" => Xsf::obtenerToken("cart_form"),
            "CART_COUNT" => $carretilla["articulos"]
        ];
        Renderer::render("cart/carretilla", $viewData);
    }

    private function procesarAccion(): void
    {
        $returnUrl = CART_URL;
        $tmpReturn = $_POST["returnUrl"] ?? "";
        if (is_string($tmpReturn) && $tmpReturn !== "" && Site::isSafeRedirect(urldecode($tmpReturn))) {
            $returnUrl = urldecode($tmpReturn);
        }
        if (!Xsf::validarToken("cart_form", $_POST["xsftoken"] ?? "")) {
            Site::redirectToWithMsg($returnUrl, "Algo no está bien, intente nuevamente.");
        }
        $accion = $_POST["accion"] ?? "";
        $productId = intval($_POST["productId"] ?? 0);
        $cantidad = intval($_POST["cantidad"] ?? 1);
        $error = "";
        switch ($accion) {
            case "add":
                $error = CartFns::agregar($productId, $cantidad);
                if ($error === "") {
                    if (($_POST["irCarretilla"] ?? "") === "1") {
                        $returnUrl = CART_URL;
                    }
                    Site::redirectToWithMsg($returnUrl, "Producto agregado a su carretilla.");
                }
                break;
            case "upd":
                $error = CartFns::actualizar($productId, $cantidad);
                $returnUrl = CART_URL;
                break;
            case "del":
                CartFns::eliminar($productId);
                $returnUrl = CART_URL;
                break;
            default:
                $error = "Acción no válida.";
        }
        if ($error !== "") {
            Site::redirectToWithMsg($returnUrl, $error);
        }
        Site::redirectTo($returnUrl);
    }
}
