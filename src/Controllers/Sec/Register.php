<?php

namespace Controllers\Sec;

use Controllers\PublicController;
use \Utilities\Validators;
use Exception;

class Register extends PublicController
{
    private $txtNombre = "";
    private $txtEmail = "";
    private $txtPswd = "";
    private $txtPswdConf = "";
    private $errorNombre = "";
    private $errorEmail ="";
    private $errorPswd = "";
    private $errorPswdConf = "";
    private $generalError = "";
    private $hasErrors = false;
    public function run() :void
    {
        if ($this->isPostBack()) {
            $this->txtNombre = trim($_POST["txtNombre"] ?? "");
            $this->txtEmail = strtolower(trim($_POST["txtEmail"] ?? ""));
            $this->txtPswd = $_POST["txtPswd"] ?? "";
            $this->txtPswdConf = $_POST["txtPswdConf"] ?? "";

            if (!preg_match("/^[\p{L} '.-]{3,80}$/u", $this->txtNombre)) {
                $this->errorNombre = "Ingrese su nombre (solo letras, de 3 a 80 caracteres).";
                $this->hasErrors = true;
            }
            if (!(Validators::IsValidEmail($this->txtEmail))) {
                $this->errorEmail = "El correo no tiene el formato adecuado";
                $this->hasErrors = true;
            }
            if (!Validators::IsValidPassword($this->txtPswd)) {
                $this->errorPswd = "La contraseña debe tener al menos 8 caracteres una mayúscula, un número y un caracter especial.";
                $this->hasErrors = true;
            }
            if ($this->txtPswd !== $this->txtPswdConf) {
                $this->errorPswdConf = "Las contraseñas no coinciden.";
                $this->hasErrors = true;
            }
            if (!$this->hasErrors && \Dao\Security\Security::getUsuarioByEmail($this->txtEmail)) {
                $this->errorEmail = "Ya existe una cuenta con este correo.";
                $this->hasErrors = true;
            }

            if (!$this->hasErrors) {
                try {
                    if (\Dao\Security\Security::newUsuario($this->txtEmail, $this->txtPswd, $this->txtNombre)) {
                        $newUser = \Dao\Security\Security::getUsuarioByEmail($this->txtEmail);

                        \Dao\Security\Security::assignRolToUser($newUser["usercod"], "CLIENTE");
                        \Utilities\Site::redirectToWithMsg("index.php?page=sec_login", "¡Usuario Registrado Satisfactoriamente! Ya puede iniciar sesión.");
                    }
                } catch (Exception $ex) {
                    error_log($ex);
                    $this->generalError = "No se pudo crear la cuenta, intente más tarde.";
                }
            }
        }
        $viewData = get_object_vars($this);
        $viewData["txtNombre"] = \Utilities\Html::e($this->txtNombre);
        $viewData["txtEmail"] = \Utilities\Html::e($this->txtEmail);
        $viewData["txtPswd"] = "";
        $viewData["txtPswdConf"] = "";
        \Views\Renderer::render("security/sigin", $viewData);
    }
}
