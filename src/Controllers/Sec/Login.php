<?php
namespace Controllers\Sec;

use Utilities\Cart\CartFns;

class Login extends \Controllers\PublicController
{
    private $txtEmail = "";
    private $txtPswd = "";
    private $errorEmail = "";
    private $errorPswd = "";
    private $generalError = "";
    private $hasError = false;
    private $redirto = "";

    public function run() :void
    {
        $tmpRedir = html_entity_decode(
            \Utilities\Context::getContextByKey("redirto"),
            ENT_QUOTES,
            "UTF-8"
        );
        if ($tmpRedir !== "" && \Utilities\Site::isSafeRedirect($tmpRedir)) {
            $this->redirto = $tmpRedir;
        }
        if ($this->isPostBack()) {
            $this->txtEmail = strtolower(trim($_POST["txtEmail"] ?? ""));
            $this->txtPswd = $_POST["txtPswd"] ?? "";

            if (!\Utilities\Validators::IsValidEmail($this->txtEmail)) {
                $this->errorEmail = "¡Correo no tiene el formato adecuado!";
                $this->hasError = true;
            }
            if (\Utilities\Validators::IsEmpty($this->txtPswd)) {
                $this->errorPswd = "¡Debe ingresar una contraseña!";
                $this->hasError = true;
            }
            if (! $this->hasError) {
                if ($dbUser = \Dao\Security\Security::getUsuarioByEmail($this->txtEmail)) {
                    if ($dbUser["userest"] != \Dao\Security\Estados::ACTIVO) {
                        $this->generalError = "¡Credenciales son incorrectas!";
                        $this->hasError = true;
                        error_log(
                            sprintf(
                                "ERROR: %d %s tiene cuenta con estado %s",
                                $dbUser["usercod"],
                                $dbUser["useremail"],
                                $dbUser["userest"]
                            )
                        );
                    }
                    if (!\Dao\Security\Security::verifyPassword($this->txtPswd, $dbUser["userpswd"])) {
                        $this->generalError = "¡Credenciales son incorrectas!";
                        $this->hasError = true;
                    }
                    if (! $this->hasError) {
                        $anonCode = CartFns::getAnnonCartCode();
                        \Utilities\Security::login(
                            $dbUser["usercod"],
                            $dbUser["username"],
                            $dbUser["useremail"]
                        );

                        \Dao\Cart\Cart::moverCarretillaAnonima($anonCode, intval($dbUser["usercod"]));
                        if ($this->redirto !== "") {
                            \Utilities\Site::redirectTo($this->redirto);
                        } else {
                            \Utilities\Site::redirectTo("index.php");
                        }
                    }
                } else {
                    $this->generalError = "¡Credenciales son incorrectas!";
                }
            }
        }
        $dataView = get_object_vars($this);
        $dataView["txtEmail"] = \Utilities\Html::e($this->txtEmail);
        $dataView["txtPswd"] = "";
        $dataView["redirto"] = urlencode($this->redirto);
        \Views\Renderer::render("security/login", $dataView);
    }
}
