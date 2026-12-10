<div class="page">
  {{if nuevo}}
  <div class="success-banner"><i class="fas fa-check-circle"></i><div><strong>¡Gracias por tu compra!</strong><br/>Tu pago fue confirmado. Nos pondremos en contacto para coordinar la entrega.</div></div>
  {{endif nuevo}}
  <div class="receipt">
    <div class="receipt-head">
      <div>
        <span class="eyebrow">Comprobante</span>
        <h1 style="margin:0">Transacción #{{trnId}}</h1>
        <span class="badge {{estadoClase}}">{{estadoDsc}}</span>
      </div>
      <dl>
        <dt>Fecha</dt><dd>{{fechaFmt}}</dd>
        <dt>Cliente</dt><dd>{{username}} ({{useremail}})</dd>
        <dt>Pasarela</dt><dd>{{trnGateway}}</dd>
        <dt>Orden</dt><dd>{{trnOrderId}}</dd>
        {{if esPagada}}
        <dt>Captura</dt><dd>{{trnCaptureId}}</dd>
        <dt>Pagado</dt><dd>{{fechaPagoFmt}}</dd>
        {{endif esPagada}}
      </dl>
    </div>
    <div class="table-wrap">
      <table class="cande-table">
        <thead><tr><th></th><th>Producto</th><th class="num">Precio</th><th class="num">Cant.</th><th class="num">Subtotal</th></tr></thead>
        <tbody>
          {{foreach lineas}}
          <tr>
            <td><img class="mini" src="{{productImgUrl}}" alt="" /></td>
            <td>{{itemName}}</td>
            <td class="num">L {{precioFmt}}</td>
            <td class="num">{{itemQty}}</td>
            <td class="num">L {{subtotalFmt}}</td>
          </tr>
          {{endfor lineas}}
        </tbody>
      </table>
    </div>
    <div class="summary" style="position:static;box-shadow:none;padding:1rem 0 0">
      <div class="row-sum total"><span>Total</span><span>L {{totalFmt}}</span></div>
      <div class="row-sum"><span>Cobrado en la pasarela</span><span>US$ {{totalUsdFmt}} (tasa L {{trnRate}})</span></div>
    </div>
    <div class="form-actions">
      <a class="btn-cande" href="index.php?page=Transacciones_MisCompras"><i class="fas fa-arrow-left"></i> Volver</a>
      <button type="button" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
    </div>
  </div>
</div>
