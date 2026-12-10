<?php

namespace Controllers\Transacciones;

use Controllers\PrivateController;
use Utilities\Transacciones\TransaccionFns;
use Controllers\PrivateNoAuthException;
use Dao\Transacciones\Transacciones;
use Utilities\Html;
use Utilities\Security;
use Utilities\Site;
use Views\Renderer;

class Detalle extends PrivateController
{
    public function run(): void
    {
        $trnId = intval($_GET["trnId"] ?? 0);
        $trn = $trnId > 0 ? Transacciones::getById($trnId) : false;
        if (!$trn) {
            Site::redirectToWithMsg("index.php?page=Transacciones_MisCompras", "La transacción no existe.");
        }
        if (intval($trn["usercod"]) !== intval(Security::getUserId())) {
            throw new PrivateNoAuthException();
        }
        $viewData = TransaccionFns::prepararEncabezado($trn);
        $lineas = [];
        foreach (Transacciones::getDetalle($trnId) as $linea) {
            $row = Html::escapeRow($linea);
            $row["precioFmt"] = Html::money($linea["itemPrice"]);
            $row["subtotalFmt"] = Html::money($linea["itemSubtotal"]);
            $lineas[] = $row;
        }
        $viewData["lineas"] = $lineas;
        $viewData["nuevo"] = ($_GET["nuevo"] ?? "") === "1" && $viewData["esPagada"];
        Renderer::render("transacciones/detalle", $viewData);
    }
}
