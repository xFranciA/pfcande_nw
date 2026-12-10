<?php

namespace Controllers;

use Utilities\Catalogo\CatalogoFns;
use Dao\Store\Catalogo;
use Utilities\Xsf;

class Index extends PublicController
{
    public function run() :void
    {
        $viewData = array();
        $viewData["destacados"] = CatalogoFns::prepararProductos(Catalogo::getDestacados(8));
        $viewData["returnUrl"] = urlencode("index.php?page=Index");
        $viewData["cartToken"] = Xsf::obtenerToken("cart_form");
        \Views\Renderer::render("index", $viewData);
    }
}
