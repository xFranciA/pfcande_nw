<?php

namespace Controllers;

abstract class PublicController implements IController
{
    protected $name = "";

    public function __construct()
    {
        $this->name = get_class($this);
        \Utilities\Nav::setPublicNavContext();
        if (\Utilities\Security::isLogged()){
            $layoutFile = \Utilities\Context::getContextByKey("PRIVATE_LAYOUT");
            if ($layoutFile !== "") {
                \Utilities\Context::setContext(
                    "layoutFile",
                    $layoutFile
                );
                \Utilities\Nav::setNavContext();
            }
        }

        try {
            \Utilities\Context::setContext(
                "CART_COUNT",
                \Utilities\Cart\CartFns::contarArticulos()
            );
        } catch (\Throwable $ex) {
            \Utilities\Context::setContext("CART_COUNT", 0);
        }
    }

    protected function isPostBack()
    {
        return $_SERVER["REQUEST_METHOD"] == "POST";
    }
}
