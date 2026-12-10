<?php

namespace Utilities\PayPal;

use Utilities\Context;

class Pasarela
{
    const PAYPAL = "PAYPAL";

    public static function getRestApi(): PayPalRestApi
    {
        return new PayPalRestApi(
            Context::getContextByKey("PAYPAL_CLIENT_ID"),
            Context::getContextByKey("PAYPAL_CLIENT_SECRET"),
            strtoupper(Context::getContextByKey("PAYPAL_CLIENT_ENV")) === "PROD" ? "live" : "sandbox"
        );
    }

    public static function getTasaCambio(): float
    {
        $tasa = floatval(Context::getContextByKey("TASA_CAMBIO_USD"));
        return $tasa > 0 ? $tasa : 26.00;
    }

    public static function aDolares(float $lempiras): float
    {
        return max(0.01, round($lempiras / self::getTasaCambio(), 2));
    }

    private function __construct()
    {
    }
}
