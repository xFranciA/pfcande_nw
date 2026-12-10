<div class="page">
  <div class="form-card">
    <span class="eyebrow">Bienvenida de vuelta</span>
    <h1>Iniciar sesión</h1>
    {{if generalError}}<div class="alert error-box">{{generalError}}</div>{{endif generalError}}
    <form method="post" action="index.php?page=sec_login{{if redirto}}&redirto={{redirto}}{{endif redirto}}">
      <div class="form-row">
        <label for="txtEmail">Correo electrónico</label>
        <input type="email" id="txtEmail" name="txtEmail" value="{{txtEmail}}" autocomplete="username" required />
        {{if errorEmail}}<div class="error">{{errorEmail}}</div>{{endif errorEmail}}
      </div>
      <div class="form-row">
        <label for="txtPswd">Contraseña</label>
        <input type="password" id="txtPswd" name="txtPswd" value="" autocomplete="current-password" required />
        {{if errorPswd}}<div class="error">{{errorPswd}}</div>{{endif errorPswd}}
      </div>
      <button class="primary" style="width:100%" id="btnLogin" type="submit">Iniciar sesión</button>
    </form>
    <p class="form-foot">¿No tienes cuenta? <a href="index.php?page=Sec_Register">Crea una aquí</a></p>
  </div>
</div>
