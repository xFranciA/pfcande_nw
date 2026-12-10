<div class="page">
  <div class="form-card">
    <span class="eyebrow">Únete a CANDE</span>
    <h1>Crea tu cuenta</h1>
    {{if generalError}}<div class="alert error-box">{{generalError}}</div>{{endif generalError}}
    <form method="post" action="index.php?page=sec_register">
      <div class="form-row">
        <label for="txtNombre">Nombre completo</label>
        <input type="text" id="txtNombre" name="txtNombre" value="{{txtNombre}}" autocomplete="name" maxlength="80" required />
        {{if errorNombre}}<div class="error">{{errorNombre}}</div>{{endif errorNombre}}
      </div>
      <div class="form-row">
        <label for="txtEmail">Correo electrónico</label>
        <input type="email" id="txtEmail" name="txtEmail" value="{{txtEmail}}" autocomplete="email" required />
        {{if errorEmail}}<div class="error">{{errorEmail}}</div>{{endif errorEmail}}
      </div>
      <div class="form-row">
        <label for="txtPswd">Contraseña</label>
        <input type="password" id="txtPswd" name="txtPswd" value="" autocomplete="new-password" required />
        {{if errorPswd}}<div class="error">{{errorPswd}}</div>{{endif errorPswd}}
        {{ifnot errorPswd}}<div class="muted small">Mínimo 8 caracteres, una mayúscula, un número y un caracter especial.</div>{{endifnot errorPswd}}
      </div>
      <div class="form-row">
        <label for="txtPswdConf">Confirmar contraseña</label>
        <input type="password" id="txtPswdConf" name="txtPswdConf" value="" autocomplete="new-password" required />
        {{if errorPswdConf}}<div class="error">{{errorPswdConf}}</div>{{endif errorPswdConf}}
      </div>
      <button class="primary" style="width:100%" id="btnSignin" type="submit">Crear cuenta</button>
    </form>
    <p class="form-foot">¿Ya tienes cuenta? <a href="index.php?page=Sec_Login">Inicia sesión</a></p>
  </div>
</div>
