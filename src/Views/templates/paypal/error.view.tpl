<div class="page center-page">
  <i class="fas fa-exclamation-circle big"></i>
  <h1>{{titulo}}</h1>
  <p class="muted">{{mensaje}}</p>
  <div class="hero-cta" style="justify-content:center">
    <a class="btn-cande primary" href="index.php?page=Cart_Carretilla">Volver a la carretilla</a>
    {{if trnId}}<a class="btn-cande" href="index.php?page=Transacciones_Detalle&trnId={{trnId}}">Ver transacción #{{trnId}}</a>{{endif trnId}}
  </div>
</div>
