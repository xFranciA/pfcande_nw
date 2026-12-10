<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Dao\Transacciones\Estados;
use Dao\Transacciones\Transacciones;
use Views\Renderer;

class Cancel extends PrivateController
{
    public function run(): void
    {
        $token = $_GET["token"] ?? "";
        $trn = is_string($token) && $token !== "" ? Transacciones::getByOrdenId($token, intval(\Utilities\Security::getUserId())) : false;
        $trnId = "";
        if ($trn && $trn["trnStatus"] === Estados::PENDIENTE) {
            Transacciones::cambiarEstado(
                intval($trn["trnId"]),
                Estados::CANCELADA,
                json_encode(["status" => "CANCELLED_BY_PAYER", "fecha" => date("c")])
            );
            $trnId = $trn["trnId"];
        }
        unset($_SESSION["orderid"]);
        Renderer::render(
            "paypal/error",
            [
                "titulo" => "Pago cancelado",
                "mensaje" => "Usted canceló el pago. Sus productos siguen en la carretilla por si desea completar la compra.",
                "trnId" => $trnId
            ]
        );
    }
}
