<?php

namespace Controllers\Mnt\Products;

use Controllers\PrivateController;
use Controllers\PrivateNoAuthException;
use Views\Renderer;
use Utilities\Site;
use Dao\Store\Products as PrdDao;
use Dao\Store\Categorias as CatDao;
use Utilities\Html;

const PRODUCT_FORM_VIEW = "mnt/products/productForm";
const PRODUCT_FORM_XSF_SEED = "85a0ed52-52c6-45b0-b641-b57a6262ddb6";
const PRODUCT_LIST_URL = "index.php?page=Mnt-Products-ProductList";
const PRODUCT_IMG_MAX_BYTES = 2097152;
const PRODUCT_IMG_TIPOS = ["image/jpeg", "image/png", "image/webp"];

const PRODUCT_CRUD_C = "Controllers\Mnt\Products\INS";
const PRODUCT_CRUD_R = "Controllers\Mnt\Products\DSP";
const PRODUCT_CRUD_U = "Controllers\Mnt\Products\UPD";
const PRODUCT_CRUD_D = "Controllers\Mnt\Products\DEL";

class ProductForm extends PrivateController
{
    private $viewData = [];

    private $productId = 0;
    private $catId = 0;
    private $productName = "";
    private $productDsc = "";
    private $productPrice = 0;
    private $productImgUrl = "";
    private $productImg = "";
    private $productImgType = "";
    private $productStock = 0;
    private $productStatus = 'ACT';

    private $mode = "NA";
    private $modeDscArr = [
        "DSP" => "Detalles de %s - %s",
        "INS" => "Crear nuevo Producto",
        "UPD" => "Actualizar %s - %s",
        "DEL" => "Eliminar %s - %s"
    ];

    private $hasErrors = false;
    private $errors = [];

    private $xsfToken = '';

    public function run(): void
    {
        $this->getQueryParams();
        if ($this->isPostBack()) {
            $this->getPostBody();
            if ($this->validatePostBody()) {
                $this->processPostBody();
            }
        }
        $this->prepareViewData();
        Renderer::render(
            PRODUCT_FORM_VIEW,
            $this->viewData
        );
    }

    private function registerError(string $error, bool $redirect): void
    {
        $this->hasErrors = true;
        $this->errors[] = $error;
        if ($redirect) {
            Site::redirectToWithMsg(PRODUCT_LIST_URL, implode("\n", $this->errors));
        }
    }
    private function getQueryParams(): void
    {
        $tmpMode = $_GET["mode"] ?? "NA";
        if ($tmpMode === "NA") {
            $this->registerError("El modo no fué enviada a este formulario", true);
        }
        if (!isset($this->modeDscArr[$tmpMode])) {
            $this->registerError("El modo no existe para este formulario", true);
        }
        $this->mode = $tmpMode;
        if ($this->mode == "INS" && !$this->isFeatureAutorized(PRODUCT_CRUD_C)) {
            throw new PrivateNoAuthException();
        }
        if ($this->mode == "DSP" && !$this->isFeatureAutorized(PRODUCT_CRUD_R)) {
            throw new PrivateNoAuthException();
        }
        if ($this->mode == "UPD" && !$this->isFeatureAutorized(PRODUCT_CRUD_U)) {
            throw new PrivateNoAuthException();
        }
        if ($this->mode == "DEL" && !$this->isFeatureAutorized(PRODUCT_CRUD_D)) {
            throw new PrivateNoAuthException();
        }
        if ($this->mode !== "INS") {
            $tmpProductId = $_GET["productId"] ?? "NA";
            if ($tmpProductId === "NA") {
                $this->registerError("El Código del Producto no fue enviado este formulario", true);
            }
            if (!is_numeric($tmpProductId)) {
                $this->registerError("El Código del Producto no es válido", true);
            }
            $this->productId = intval($tmpProductId);
            $tmpProductoRow = PrdDao::getById($this->productId);
            if (!$tmpProductoRow) {
                $tmpProductoRow = [];
            }
            if (count($tmpProductoRow) === 0) {
                $this->registerError("Producto no existe", true);
            }

            $this->productId = $tmpProductoRow["productId"];
            $this->catId = intval($tmpProductoRow["catId"]);
            $this->productName = $tmpProductoRow["productName"];
            $this->productDsc = $tmpProductoRow["productDsc"];
            $this->productPrice = $tmpProductoRow["productPrice"];
            $this->productImgUrl = $tmpProductoRow["productImgUrl"];
            $this->productStock = $tmpProductoRow["productStock"];
            $this->productStatus = $tmpProductoRow["productStatus"];
        }
    }
    private function getPostBody(): void
    {
        $this->validateXsfToken($_POST["xsftoken"] ?? "");
        if ($this->mode === "DEL" || $this->mode === "DSP") {
            return;
        }
        $this->catId = intval($_POST["catId"] ?? "0");
        $this->productName = trim($_POST["productName"] ?? "");
        $this->productDsc = trim($_POST["productDsc"] ?? "");
        $this->productPrice = floatval($_POST["productPrice"] ?? "0");
        $this->productStock = intval($_POST["productStock"] ?? "0");
        $this->productStatus = $_POST["productStatus"] ?? "";
    }
    private function validatePostBody(): bool
    {
        if ($this->mode === "DEL") {
            return true;
        }
        if (mb_strlen($this->productName) < 3 || mb_strlen($this->productName) > 255) {
            $this->registerError("El nombre debe tener entre 3 y 255 caracteres.", false);
        }
        if (mb_strlen($this->productDsc) < 10) {
            $this->registerError("La descripción debe tener al menos 10 caracteres.", false);
        }
        if ($this->productPrice <= 0 || $this->productPrice > 100000) {
            $this->registerError("El precio debe ser mayor a cero.", false);
        }
        if ($this->productStock < 0 || $this->productStock > 100000) {
            $this->registerError("El inventario no puede ser negativo.", false);
        }
        if (!in_array($this->productStatus, ["ACT", "INA"])) {
            $this->registerError("Estado no válido.", false);
        }
        if (!CatDao::getById($this->catId)) {
            $this->registerError("Seleccione una categoría válida.", false);
        }

        $this->validarImagen();
        return !$this->hasErrors;
    }
    private function validarImagen(): void
    {
        $archivo = $_FILES["productImg"] ?? null;
        $sinArchivo = !$archivo || ($archivo["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE;
        if ($sinArchivo) {
            if ($this->mode === "INS") {
                $this->registerError("Seleccione la imagen del producto.", false);
            }
            return;
        }
        if ($archivo["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo["tmp_name"])) {
            $this->registerError("No se pudo subir la imagen, intente nuevamente.", false);
            return;
        }
        if ($archivo["size"] > PRODUCT_IMG_MAX_BYTES) {
            $this->registerError("La imagen no debe pesar más de 2 MB.", false);
            return;
        }
        $info = @getimagesize($archivo["tmp_name"]);
        if (!$info || !in_array($info["mime"], PRODUCT_IMG_TIPOS)) {
            $this->registerError("La imagen debe ser JPG, PNG o WEBP.", false);
            return;
        }
        $this->productImg = file_get_contents($archivo["tmp_name"]);
        $this->productImgType = $info["mime"];
    }

    private function processPostBody(): void
    {
        switch ($this->mode) {
            case "INS":
                if (PrdDao::new(
                    $this->catId,
                    $this->productName,
                    $this->productDsc,
                    $this->productPrice,
                    $this->productImg,
                    $this->productImgType,
                    $this->productStock,
                    $this->productStatus
                )) {
                    Site::redirectToWithMsg(PRODUCT_LIST_URL, "Producto Agregado Satisfactoriamente");
                }
                break;
            case "UPD":
                if (PrdDao::update(
                    $this->catId,
                    $this->productName,
                    $this->productDsc,
                    $this->productPrice,
                    $this->productStock,
                    $this->productStatus,
                    $this->productId
                )) {
                    if ($this->productImg !== "") {
                        PrdDao::updateImagen($this->productId, $this->productImg, $this->productImgType);
                    }
                    Site::redirectToWithMsg(PRODUCT_LIST_URL, "Producto Actualizado Satisfactoriamente");
                }
                break;
            case "DEL":
                if (PrdDao::delete(
                    $this->productId
                )) {
                    Site::redirectToWithMsg(PRODUCT_LIST_URL, "Producto desactivado satisfactoriamente (ya no se muestra en el catálogo)");
                }
                break;
        }
    }
    private function generarXsfToken()
    {
        $token =  hash("sha256", bin2hex(random_bytes(16)) . time() . PRODUCT_FORM_XSF_SEED);
        $_SESSION["PRODUCT_FORM_XSF_T"] = $token;
        $this->xsfToken = $token;
    }
    private function validateXsfToken($token)
    {
        if (isset($_SESSION["PRODUCT_FORM_XSF_T"])) {
            if (!is_string($token) || !hash_equals($_SESSION["PRODUCT_FORM_XSF_T"], $token)) {
                $this->registerError("Algo no esta bien, intente nuevamente!", true);
            }
        } else {
            $this->registerError("Algo no esta bien, intente nuevamente!", true);
        }
    }
    private function prepareViewData(): void
    {
        $this->viewData["mode"] = $this->mode;

        $this->viewData["modeDsc"] = Html::e(sprintf(
            $this->modeDscArr[$this->mode],
            $this->productId,
            $this->productName
        ));

        $this->viewData["productId"] = $this->productId;
        $this->viewData["productName"] = Html::e($this->productName);
        $this->viewData["productDsc"] = Html::e($this->productDsc);
        $this->viewData["productPrice"] = $this->productPrice;
        $this->viewData["productImgUrl"] = Html::e($this->productImgUrl);
        $this->viewData["productStock"] = $this->productStock;
        $this->viewData["productStatus"] = $this->productStatus;
        $this->viewData["status_" . $this->productStatus] = "selected";
        $this->viewData["hasErrors"] = $this->hasErrors;
        $this->viewData["errors"] = array_map(function ($e) {
            return ["error" => Html::e($e)];
        }, $this->errors);
        $categories = [];
        foreach (CatDao::getAll() as $cat) {
            $categories[] = [
                "catId" => $cat["catId"],
                "catName" => Html::e($cat["catName"]) . ($cat["catStatus"] !== "ACT" ? " (inactiva)" : ""),
                "selected" => intval($cat["catId"]) === intval($this->catId) ? "selected" : ""
            ];
        }
        $this->viewData["categories"] = $categories;
        $this->viewData["disabled"] = "";
        $this->viewData["readonly"] = "";
        $this->viewData["showGuardar"] = true;
        if (in_array($this->mode, ["DSP", "DEL"])) {
            $this->viewData["readonly"] = "readonly";
            $this->viewData["disabled"] = "disabled";
            $this->viewData["showGuardar"] = ($this->mode !== "DSP");
        }

        $this->viewData["action"] = "index.php?page=Mnt-Products-ProductForm&mode=" . $this->mode;
        if ($this->mode !== "INS") {
            $this->viewData["action"] .= "&productId=" . $this->productId;
        }
        $this->generarXsfToken();
        $this->viewData["xsftoken"] = $this->xsfToken;
    }
}
