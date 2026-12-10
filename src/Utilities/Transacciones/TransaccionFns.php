<?php

namespace Utilities\Transacciones;

use Dao\Transacciones\Estados;
use Utilities\Html;

class TransaccionFns
{
    public static function prepararEncabezado(array $trn): array
    {
        $row = Html::escapeRow($trn);
        $row["estadoDsc"] = Estados::descripcion($trn["trnStatus"]);
        $row["estadoClase"] = strtolower($trn["trnStatus"]);
        $row["totalFmt"] = Html::money($trn["trnTotal"]);
        $row["totalUsdFmt"] = Html::money($trn["trnTotalUsd"]);
        $row["fechaFmt"] = date("d/m/Y h:i A", strtotime($trn["trnDate"]));
        $row["fechaPagoFmt"] = $trn["trnPaidAt"] ?? "" ? date("d/m/Y h:i A", strtotime($trn["trnPaidAt"])) : "";
        $row["esPagada"] = $trn["trnStatus"] === Estados::PAGADA;
        return $row;
    }

    public static function prepararEncabezados(array $trns): array
    {
        return array_map([self::class, "prepararEncabezado"], $trns);
    }

    private function __construct()
    {
    }
}
