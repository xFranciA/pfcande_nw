<div class="page center-page">
  <i class="fas fa-fire-alt big"></i>
  <h1>Oops.</h1>
  <h2>Error {{CLIENT_ERROR_CODE}}, {{CLIENT_ERROR_MSG}}</h2>
  <a class="btn-cande primary" href="index.php">Volver al inicio</a>
  {{if DEVELOPMENT}}
  <hr/>
  <h3>{{ERROR_CODE}}</h3>
  <p class="small muted">{{ERROR_MSG}}</p>
  {{endif DEVELOPMENT}}
</div>
