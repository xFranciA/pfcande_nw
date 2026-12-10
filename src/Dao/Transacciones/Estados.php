<?php

namespace Dao\Transacciones;

final class Estados extends \Utilities\Enum
{
    const PENDIENTE = "PND";
    const PAGADA = "PAG";
    const CANCELADA = "CAN";
    const ERROR = "ERR";

    public static function descripcion(string $estado): string
    {
        $dsc = [
            self::PENDIENTE => "Pendiente",
            self::PAGADA => "Pagada",
            self::CANCELADA => "Cancelada",
            self::ERROR => "Rechazada"
        ];
        return $dsc[$estado] ?? $estado;
    }
}
