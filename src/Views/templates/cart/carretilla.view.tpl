<div class="page">
  <span class="eyebrow">Tu pedido</span>
  <h1>Carretilla de compra</h1>
  {{if hayAvisos}}
  <div class="alert info">
    {{foreach avisos}}<div><i class="fas fa-info-circle"></i> {{texto}}</div>{{endfor avisos}}
  </div>
  {{endif hayAvisos}}
  {{if hayLineas}}
  <div class="cart-layout">
    <div class="cart-lines">
      {{foreach lineas}}
      <div class="cart-line">
        <img src="{{productImgUrl}}" alt="{{productName}}" />
        <div>
          <h3><a href="index.php?page=Catalogo_Producto&productId={{productId}}">{{productName}}</a></h3>
          <p class="muted small">L {{precioFmt}} c/u</p>
          <div class="line-actions">
            <form method="post" action="index.php?page=Cart_Carretilla" class="flex align-center" style="gap:.4rem">
              <input type="hidden" name="xsftoken" value="{{~cartToken}}" />
              <input type="hidden" name="accion" value="upd" />
              <input type="hidden" name="productId" value="{{productId}}" />
              <input type="number" name="cantidad" value="{{crrctd}}" min="0" max="50" aria-label="Cantidad" />
              <button type="submit" class="small">Actualizar</button>
            </form>
            <form method="post" action="index.php?page=Cart_Carretilla" onsubmit="return confirm('¿Quitar este producto de la carretilla?');">
              <input type="hidden" name="xsftoken" value="{{~cartToken}}" />
              <input type="hidden" name="accion" value="del" />
              <input type="hidden" name="productId" value="{{productId}}" />
              <button type="submit" class="link small"><i class="far fa-trash-alt"></i> Quitar</button>
            </form>
          </div>
        </div>
        <div class="line-total"><small class="muted">L</small> {{subtotalFmt}}</div>
      </div>
      {{endfor lineas}}
    </div>
    <aside class="summary">
      <h3>Resumen</h3>
      <div class="row-sum"><span>Artículos</span><span>{{articulos}}</span></div>
      <div class="row-sum"><span>Entrega</span><span>A coordinar</span></div>
      <div class="row-sum total"><span>Total</span><span>L {{totalFmt}}</span></div>
      <p class="muted small">Precios con ISV incluido.</p>
      {{if isLogged}}
      <a class="btn-cande primary" href="index.php?page=Checkout_Checkout"><i class="fas fa-lock"></i> Proceder al pago</a>
      {{endif isLogged}}
      {{ifnot isLogged}}
      <a class="btn-cande primary" href="index.php?page=Sec_Login&redirto=index.php%3Fpage%3DCheckout_Checkout"><i class="fas fa-sign-in-alt"></i> Inicia sesión para pagar</a>
      <a class="btn-cande" href="index.php?page=Sec_Register">Crear cuenta</a>
      {{endifnot isLogged}}
      <a class="btn-cande" href="index.php?page=Catalogo_Catalogo">Seguir comprando</a>
      <p class="note"><i class="far fa-clock"></i> Reservamos tus productos durante {{minutosReserva}} minutos{{ifnot isLogged}}; al iniciar sesión la reserva se extiende a 6 horas{{endifnot isLogged}}.</p>
    </aside>
  </div>
  {{endif hayLineas}}
  {{ifnot hayLineas}}
  <div class="empty">
    <i class="fas fa-shopping-bag"></i>
    <h3>Tu carretilla está vacía</h3>
    <p class="muted">Descubre nuestras velas artesanales de soja.</p>
    <a class="btn-cande primary" href="index.php?page=Catalogo_Catalogo">Ir al catálogo</a>
  </div>
  {{endifnot hayLineas}}
</div>
