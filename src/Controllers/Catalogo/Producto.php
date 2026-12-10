<?php

namespace Controllers\Catalogo;

use Controllers\PublicController;
use Utilities\Catalogo\CatalogoFns;
use Dao\Cart\Cart;
use Utilities\Html;
use Utilities\Site;
use Utilities\Xsf;
use Views\Renderer;

class Producto extends PublicController
{
    public function run(): void
    {
        $productId = intval($_GET["productId"] ?? 0);
        $producto = $productId > 0 ? Cart::getProductoDisponible($productId) : false;
        if (!$producto) {
            Site::redirectToWithMsg("index.php?page=Catalogo_Catalogo", "El producto solicitado no está disponible.");
        }
        $viewData = CatalogoFns::prepararProducto($producto);
        $viewData["productDsc"] = nl2br(Html::e($producto["productDsc"]));
        $viewData["returnUrl"] = urlencode("index.php?page=Catalogo_Producto&productId=" . $productId);
        $viewData["cartToken"] = Xsf::obtenerToken("cart_form");
        Renderer::render("catalogo/producto", $viewData);
    }
}
