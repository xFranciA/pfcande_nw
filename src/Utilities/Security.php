<?php

namespace Utilities;

use Dao\Security\Security as DaoSecurity;
class Security {
    private function __construct()
    {
    }
    private function __clone()
    {
    }
    public static function logout()
    {
        unset($_SESSION["login"]);
        \Utilities\Nav::invalidateNavData();
        $_SESSION = array();
        session_regenerate_id(true);
    }
    public static function login($userId, $userName, $userEmail)
    {
        session_regenerate_id(true);
        \Utilities\Nav::invalidateNavData();
        $_SESSION["login"] = array(
            "isLogged" => true,
            "userId" => $userId,
            "userName" => htmlspecialchars((string) $userName, ENT_QUOTES, "UTF-8"),
            "userEmail" => $userEmail
        );
    }
    public static function isLogged():bool
    {
        return isset($_SESSION["login"]) && $_SESSION["login"]["isLogged"];
    }
    public static function getUser()
    {
        if (isset($_SESSION["login"])) {
            return $_SESSION["login"];
        }
        return false;
    }
    public static function getUserId()
    {
        if (isset($_SESSION["login"])) {
            return $_SESSION["login"]["userId"];
        }
        return 0;
    }
    public static function isAuthorized($userId, $function, $type = 'FNC'):bool
    {
        if (\Utilities\Context::getContextByKey("DEVELOPMENT") == "1") {
            $functionInDb = DaoSecurity::getFeature($function);
            if (!$functionInDb) {
                DaoSecurity::addNewFeature($function, $function, "ACT", $type);
            }
        }
        return DaoSecurity::getFeatureByUsuario($userId, $function);
    }
}
