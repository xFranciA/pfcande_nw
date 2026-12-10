<?php

namespace Controllers\Catalogo;

use Controllers\IController;
use Dao\Store\Products;

class Imagen implements IController
{
    public function run(): void
    {
        $productId = intval($_GET["productId"] ?? 0);
        $imagen = $productId > 0 ? Products::getImagen($productId) : false;
        if (!$imagen || empty($imagen["productImg"])) {
            header("Content-Type: image/svg+xml");
            header("Cache-Control: public, max-age=3600");
            echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400"><rect width="400" height="400" fill="#efe5d6"/><text x="200" y="210" font-family="Georgia" font-size="28" text-anchor="middle" fill="#9a7550">CANDE</text></svg>';
            return;
        }
        header("Content-Type: " . $imagen["productImgType"]);
        header("Content-Length: " . strlen($imagen["productImg"]));
        header("Cache-Control: public, max-age=86400");
        echo $imagen["productImg"];
    }
}
