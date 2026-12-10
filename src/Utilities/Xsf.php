<?php

namespace Utilities;

class Xsf
{
    private const SEED = "c4nd3-v3l4s-4rt3s4n4l3s-xsf";

    public static function generarToken(string $formName): string
    {
        $token = hash(
            "sha256",
            bin2hex(random_bytes(16)) . time() . self::SEED . $formName
        );
        $_SESSION["XSF_" . $formName] = $token;
        return $token;
    }

    public static function obtenerToken(string $formName): string
    {
        if (isset($_SESSION["XSF_" . $formName])) {
            return $_SESSION["XSF_" . $formName];
        }
        return self::generarToken($formName);
    }

    public static function validarToken(string $formName, $token): bool
    {
        if (!is_string($token) || !isset($_SESSION["XSF_" . $formName])) {
            return false;
        }
        return hash_equals($_SESSION["XSF_" . $formName], $token);
    }

    private function __construct()
    {
    }
}
