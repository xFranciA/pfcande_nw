<?php

namespace Controllers\Catalogo;

use Controllers\PublicController;
use Utilities\Catalogo\CatalogoFns;
use Dao\Store\Catalogo as CatalogoDao;
use Utilities\Html;
use Utilities\Paging;
use Utilities\Xsf;
use Views\Renderer;

const CATALOGO_VIEW = "catalogo/catalogo";

class Catalogo extends PublicController
{
    private $texto = "";
    private $catId = 0;
    private $orden = "recientes";
    private $pageNum = 1;
    private $itemsPerPage = 12;

    public function run(): void
    {
        $this->getQueryParams();
        $total = CatalogoDao::contar($this->texto, $this->catId);
        $paginas = max(1, intval(ceil($total / $this->itemsPerPage)));
        if ($this->pageNum > $paginas) {
            $this->pageNum = $paginas;
        }
        $productos = CatalogoDao::buscar(
            $this->texto,
            $this->catId,
            $this->orden,
            $this->pageNum,
            $this->itemsPerPage
        );

        $categories = [];
        $categoriaActual = "Todo el catálogo";
        foreach (CatalogoDao::getCategoriasActivas() as $categoria) {
            $categoria = Html::escapeRow($categoria);
            $categoria["activa"] = intval($categoria["catId"]) === $this->catId ? "active" : "";
            if ($categoria["activa"]) {
                $categoriaActual = $categoria["catName"];
            }
            $categories[] = $categoria;
        }

        $baseUrl = sprintf(
            "index.php?page=Catalogo_Catalogo&catId=%d&orden=%s&texto=%s&itemsPerPage=%d",
            $this->catId,
            urlencode($this->orden),
            urlencode($this->texto),
            $this->itemsPerPage
        );

        $viewData = [
            "productos" => CatalogoFns::prepararProductos($productos),
            "hayProductos" => count($productos) > 0,
            "categories" => $categories,
            "todasActiva" => $this->catId === 0 ? "active" : "",
            "categoriaActual" => $categoriaActual,
            "texto" => Html::e($this->texto),
            "catId" => $this->catId,
            "totalProductos" => $total,
            "orden_" . $this->orden => "selected",
            "pagination" => $total > $this->itemsPerPage
                ? Paging::getPagination($total, $this->itemsPerPage, $this->pageNum, $baseUrl, "Catalogo_Catalogo")
                : "",
            "returnUrl" => urlencode("index.php?" . ($_SERVER["QUERY_STRING"] ?? "")),
            "cartToken" => Xsf::obtenerToken("cart_form")
        ];
        Renderer::render(CATALOGO_VIEW, $viewData);
    }

    private function getQueryParams(): void
    {
        $this->texto = mb_substr(trim($_GET["texto"] ?? ""), 0, 60);
        $this->catId = intval($_GET["catId"] ?? 0);
        $tmpOrden = $_GET["orden"] ?? "recientes";
        $this->orden = isset(CatalogoDao::ORDENES[$tmpOrden]) ? $tmpOrden : "recientes";
        $this->pageNum = max(1, intval($_GET["pageNum"] ?? 1));
        $tmpItems = intval($_GET["itemsPerPage"] ?? 12);
        $this->itemsPerPage = in_array($tmpItems, [6, 12, 24, 48]) ? $tmpItems : 12;
    }
}
