<div class="page">
  <span class="eyebrow">Paso final</span>
  <h1>Confirmar compra</h1>
  {{if hayAvisos}}
  <div class="alert warn">
    {{foreach avisos}}<div><i class="fas fa-exclamation-triangle"></i> {{texto}}</div>{{endfor avisos}}
    <div>Revise su carretilla antes de pagar.</div>
  </div>
  {{endif hayAvisos}}
  <div class="cart-layout">
    <div class="table-wrap">
      <table class="cande-table">
        <thead><tr><th>Producto</th><th class="num">Precio</th><th class="num">Cant.</th><th class="num">Subtotal</th></tr></thead>
        <tbody>
          {{foreach lineas}}
          <tr>
            <td>{{productName}}</td>
            <td class="num">L {{precioFmt}}</td>
            <td class="num">{{crrctd}}</td>
            <td class="num">L {{subtotalFmt}}</td>
          </tr>
          {{endfor lineas}}
        </tbody>
      </table>
    </div>
    <aside class="summary">
      <h3>Pago</h3>
      <div class="row-sum"><span>Cliente</span><span>{{clienteEmail}}</span></div>
      <div class="row-sum total"><span>Total</span><span>L {{totalFmt}}</span></div>
      <div class="row-sum"><span>Cobro en USD</span><span>$ {{totalUsdFmt}}</span></div>
      <p class="muted small">Tasa de cambio: L {{tasaCambio}} por US$ 1. PayPal procesa el pago en dólares.</p>
      <form method="post" action="index.php?page=Checkout_Checkout">
        <input type="hidden" name="xsftoken" value="{{xsftoken}}" />
        <button type="submit" class="primary"><i class="fab fa-paypal"></i> Pagar con PayPal</button>
      </form>
      <a class="btn-cande" href="index.php?page=Cart_Carretilla">Volver a la carretilla</a>
      <p class="note"><i class="fas fa-shield-alt"></i> Será redirigido a PayPal para aprobar el pago.</p>
    </aside>
  </div>
</div>
