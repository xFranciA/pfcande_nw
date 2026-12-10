<?php

namespace Controllers\Transacciones;

use Controllers\PrivateController;
use Utilities\Transacciones\TransaccionFns;
use Dao\Transacciones\Transacciones;
use Utilities\Html;
use Utilities\Security;
use Views\Renderer;

class MisCompras extends PrivateController
{
    public function run(): void
    {
        $transacciones = TransaccionFns::prepararEncabezados(
            Transacciones::getByUsuario(intval(Security::getUserId()))
        );
        $totalPagado = 0;
        $comprasPagadas = 0;
        foreach ($transacciones as $trn) {
            if ($trn["esPagada"]) {
                $totalPagado += floatval($trn["trnTotal"]);
                $comprasPagadas++;
            }
        }
        Renderer::render(
            "transacciones/miscompras",
            [
                "transacciones" => $transacciones,
                "hayTransacciones" => count($transacciones) > 0,
                "comprasPagadas" => $comprasPagadas,
                "totalPagadoFmt" => Html::money($totalPagado)
            ]
        );
    }
}
