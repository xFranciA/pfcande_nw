<?php

namespace Controllers\Checkout;

use Controllers\PrivateController;
use Dao\Transacciones\Transacciones;
use Utilities\Cart\CartFns;
use Utilities\Html;
use Utilities\PayPal\Pasarela;
use Utilities\PayPal\PayPalOrder;
use Utilities\Security;
use Utilities\Site;
use Utilities\Xsf;
use Views\Renderer;

class Checkout extends PrivateController
{
    public function run(): void
    {
        $carretilla = CartFns::getCarretilla();
        if (count($carretilla["lineas"]) === 0) {
            Site::redirectToWithMsg("index.php?page=Cart_Carretilla", "Su carretilla está vacía.");
        }
        $lineas = $this->calcularLineas($carretilla["lineas"]);
        $totalUsd = 0;
        foreach ($lineas as $linea) {
            $totalUsd += $linea["precioUsd"] * intval($linea["crrctd"]);
        }
        $totalUsd = round($totalUsd, 2);

        if ($this->isPostBack()) {
            if (!Xsf::validarToken("checkout", $_POST["xsftoken"] ?? "")) {
                Site::redirectToWithMsg("index.php?page=Checkout_Checkout", "Algo no está bien, intente nuevamente.");
            }
            if (count($carretilla["avisos"]) > 0) {
                Site::redirectToWithMsg("index.php?page=Cart_Carretilla", implode("\n", $carretilla["avisos"]));
            }
            $this->pagarConPayPal($lineas, $carretilla["total"]);
        }

        $vistaLineas = [];
        foreach ($lineas as $linea) {
            $row = Html::escapeRow($linea);
            $row["precioFmt"] = Html::money($linea["crrprc"]);
            $row["subtotalFmt"] = Html::money($linea["subtotal"]);
            $vistaLineas[] = $row;
        }
        $user = Security::getUser();
        Renderer::render(
            "paypal/checkout",
            [
                "lineas" => $vistaLineas,
                "avisos" => array_map(function ($a) {
                    return ["texto" => Html::e($a)];
                }, $carretilla["avisos"]),
                "hayAvisos" => count($carretilla["avisos"]) > 0,
                "totalFmt" => Html::money($carretilla["total"]),
                "totalUsdFmt" => Html::money($totalUsd),
                "tasaCambio" => Html::money(Pasarela::getTasaCambio()),
                "clienteEmail" => Html::e($user["userEmail"] ?? ""),
                "xsftoken" => Xsf::generarToken("checkout")
            ]
        );
    }

    private function calcularLineas(array $lineas): array
    {
        foreach ($lineas as $i => $linea) {
            $lineas[$i]["precioUsd"] = Pasarela::aDolares(floatval($linea["crrprc"]));
        }
        return $lineas;
    }

    private function pagarConPayPal(array $lineas, float $total): void
    {
        $baseUrl = Site::getBaseUrl();
        $referencia = sprintf("CANDE-%d-%d", Security::getUserId(), time());
        $PayPalOrder = new PayPalOrder(
            $referencia,
            $baseUrl . "/index.php?page=Checkout_Cancel",
            $baseUrl . "/index.php?page=Checkout_Accept"
        );
        foreach ($lineas as $linea) {
            $PayPalOrder->addItem(
                $linea["productName"],
                "CANDE Velas Artesanales",
                "CANDE-" . $linea["productId"],
                $linea["precioUsd"],
                0,
                intval($linea["crrctd"]),
                "PHYSICAL_GOODS"
            );
        }
        try {
            $PayPalRestApi = Pasarela::getRestApi();
            $PayPalRestApi->getAccessToken();
            $response = $PayPalRestApi->createOrder($PayPalOrder);
        } catch (\Throwable $ex) {
            error_log($ex);
            Site::redirectToWithMsg("index.php?page=Checkout_Checkout", "No fue posible conectar con PayPal. Intente más tarde.");
        }
        if (!isset($response->id) || !isset($response->links)) {
            error_log("PayPal createOrder: " . json_encode($response));
            Site::redirectToWithMsg("index.php?page=Checkout_Checkout", "PayPal rechazó la orden. Intente más tarde.");
        }
        Transacciones::crearPendiente(
            intval(Security::getUserId()),
            Pasarela::PAYPAL,
            $response->id,
            $total,
            $PayPalOrder->getTotal(),
            Pasarela::getTasaCambio(),
            $lineas
        );
        $_SESSION["orderid"] = $response->id;
        foreach ($response->links as $link) {
            if ($link->rel == "approve" || $link->rel == "payer-action") {
                Site::redirectTo($link->href);
            }
        }
        Site::redirectToWithMsg("index.php?page=Checkout_Checkout", "PayPal no devolvió el enlace de aprobación.");
    }
}
