<div class="page">
  <span class="eyebrow">Mi cuenta</span>
  <h1>Mis compras</h1>
  <div class="stats">
    <div class="stat"><div class="label">Compras pagadas</div><div class="value">{{comprasPagadas}}</div></div>
    <div class="stat"><div class="label">Total comprado</div><div class="value">L {{totalPagadoFmt}}</div></div>
  </div>
  {{if hayTransacciones}}
  <div class="table-wrap">
    <table class="cande-table">
      <thead>
        <tr><th>#</th><th>Fecha</th><th>Pasarela</th><th>Estado</th><th class="num">Artículos</th><th class="num">Total</th><th></th></tr>
      </thead>
      <tbody>
        {{foreach transacciones}}
        <tr>
          <td>{{trnId}}</td>
          <td>{{fechaFmt}}</td>
          <td>{{trnGateway}}</td>
          <td><span class="badge {{estadoClase}}">{{estadoDsc}}</span></td>
          <td class="num">{{articulos}}</td>
          <td class="num">L {{totalFmt}}</td>
          <td><a class="row-action" href="index.php?page=Transacciones_Detalle&trnId={{trnId}}">Ver detalle</a></td>
        </tr>
        {{endfor transacciones}}
      </tbody>
    </table>
  </div>
  {{endif hayTransacciones}}
  {{ifnot hayTransacciones}}
  <div class="empty">
    <i class="fas fa-receipt"></i>
    <h3>Aún no tienes compras</h3>
    <a class="btn-cande primary" href="index.php?page=Catalogo_Catalogo">Ir al catálogo</a>
  </div>
  {{endifnot hayTransacciones}}
</div>
