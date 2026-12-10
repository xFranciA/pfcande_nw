<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Dao\Transacciones\Estados;
use Dao\Transacciones\Transacciones;
use Utilities\PayPal\Pasarela;
use Utilities\Site;
use Views\Renderer;

class Accept extends PrivateController
{
    public function run(): void
    {
        $token = $_GET["token"] ?? "";
        $trn = is_string($token) && $token !== "" ? Transacciones::getByOrdenId($token, intval(\Utilities\Security::getUserId())) : false;
        if (!$trn) {
            Site::redirectToWithMsg("index.php?page=Transacciones_MisCompras", "No se encontró la orden solicitada.");
        }
        if ($trn["trnStatus"] !== Estados::PENDIENTE) {
            Site::redirectTo("index.php?page=Transacciones_Detalle&trnId=" . $trn["trnId"]);
        }

        $result = null;
        try {
            $result = Pasarela::getRestApi()->captureOrder($trn["trnOrderId"]);
        } catch (\Throwable $ex) {
            error_log($ex);
        }
        $respuesta = json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($result && isset($result->status) && $result->status === "COMPLETED") {
            $capturaId = $result->purchase_units[0]->payments->captures[0]->id ?? $result->id;
            $pagador = $result->payer->email_address ?? "";
            Transacciones::confirmarPago(intval($trn["trnId"]), $capturaId, $pagador, $respuesta);
            unset($_SESSION["orderid"]);
            Site::redirectTo("index.php?page=Transacciones_Detalle&trnId=" . $trn["trnId"] . "&nuevo=1");
        }

        Transacciones::cambiarEstado(intval($trn["trnId"]), Estados::ERROR, $respuesta ?: "Sin respuesta de PayPal");
        Renderer::render(
            "paypal/error",
            [
                "titulo" => "No se pudo completar el pago",
                "mensaje" => "PayPal no confirmó el cobro. Su carretilla se mantiene; puede intentarlo de nuevo.",
                "trnId" => $trn["trnId"]
            ]
        );
    }
}
