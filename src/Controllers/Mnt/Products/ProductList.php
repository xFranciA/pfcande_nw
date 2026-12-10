<?php

namespace Controllers\Mnt\Products;

use Controllers\PrivateController;
use Dao\Store\Products as ProductsDao;
use Views\Renderer;

const PRODUCT_LIST_VIEW = "mnt/products/productList";
const PRODUCT_CRUD_C = "Controllers\Mnt\Products\INS";
const PRODUCT_CRUD_R = "Controllers\Mnt\Products\DSP";
const PRODUCT_CRUD_U = "Controllers\Mnt\Products\UPD";
const PRODUCT_CRUD_D = "Controllers\Mnt\Products\DEL";
class ProductList extends PrivateController
{
    public function run(): void
    {
        $viewData = [
            "products" => array_map(function ($p) {
                $row = \Utilities\Html::escapeRow($p);
                $row["precioFmt"] = \Utilities\Html::money($p["productPrice"]);
                $row["activo"] = $p["productStatus"] === "ACT";
                return $row;
            }, ProductsDao::getAll()),
            "create" => $this->isFeatureAutorized(PRODUCT_CRUD_C),
            "read" => $this->isFeatureAutorized(PRODUCT_CRUD_R),
            "update" => $this->isFeatureAutorized(PRODUCT_CRUD_U),
            "delete" => $this->isFeatureAutorized(PRODUCT_CRUD_D),
        ];
        Renderer::render(
            PRODUCT_LIST_VIEW,
            $viewData
        );
    }
}
