<?php

namespace Utilities;

class Site
{
    public static function configure()
    {
        $donenv = new \Utilities\DotEnv("parameters.env");
        \Utilities\Context::setArrayToContext($donenv->load());
        date_default_timezone_set(\Utilities\Context::getContextByKey("TIMEZONE"));
        \Utilities\Context::setContext('CURRENT_YEAR', date("Y"));
    }
    public static function getPageRequest()
    {
        $pageRequest = Context::getContextByKey("PUBLIC_DEFAULT_CONTROLLER");
        if (\Utilities\Security::isLogged()) {
            $pageRequest = Context::getContextByKey("PRIVATE_DEFAULT_CONTROLLER");
        }
        if (isset($_GET["page"]) && is_string($_GET["page"])) {
            if (preg_match("/^[A-Za-z0-9_\\-\\.]{1,120}$/", $_GET["page"])) {
                $pageRequest = implode(
                    "\\",
                    array_map("ucfirst", preg_split("/[_\\-\\.]/", $_GET["page"]))
                );
            } else {
                $pageRequest = "Error";
            }
        }

        foreach ($_GET as $getKey => $getValue) {
            if (!is_string($getKey) || !is_string($getValue)) {
                continue;
            }
            if (Context::getContextByKey($getKey) !== "" || isset($_SESSION[$getKey])) {
                continue;
            }
            Context::setContext($getKey, htmlspecialchars($getValue, ENT_QUOTES, "UTF-8"));
        }
        Context::setContext("request_uri", $_SERVER["REQUEST_URI"]);
        return "Controllers\\" . $pageRequest;
    }

    public static function isSafeRedirect($url): bool
    {
        $url = html_entity_decode($url, ENT_QUOTES, "UTF-8");
        if (preg_match("/^(https?:)?\\/\\//i", $url) || strpos($url, "\\") !== false) {
            return false;
        }
        return preg_match("/^(\\/[^\\/]|index\\.php)/", $url) === 1;
    }

    public static function getBaseUrl(): string
    {
        $appUrl = Context::getContextByKey("APP_URL");
        if ($appUrl !== "") {
            return rtrim($appUrl, "/");
        }
        $isHttps = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
            || (($_SERVER["HTTP_X_FORWARDED_PROTO"] ?? "") === "https");
        $baseDir = trim(Context::getContextByKey("BASE_DIR"), "/");
        return ($isHttps ? "https://" : "http://") . $_SERVER["HTTP_HOST"]
            . ($baseDir !== "" ? "/" . $baseDir : "");
    }

    public static function redirectTo($url)
    {
        if (Context::getContextByKey("USE_URLREWRITE") == "1") {
            header("Location:" . \Views\Renderer::rewriteUrl($url));
        } else {
            header("Location:" . $url);
        }

        die();
    }
    public static function redirectToWithMsg($url, $msg)
    {
        echo '<script>alert(' . json_encode($msg) . ');';
        echo ' window.location.assign(' . json_encode($url) . ');</script>';
        die();
    }
    public static function logError($ex, $errorCode)
    {
        error_log($ex);
        \Utilities\Context::setContext("ERROR_CODE", $errorCode);
        \Utilities\Context::setContext("ERROR_MSG", $ex);
    }
}
