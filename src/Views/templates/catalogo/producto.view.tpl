<div class="page">
  <div class="breadcrumb"><a href="index.php?page=Catalogo_Catalogo">Catálogo</a> / <a href="index.php?page=Catalogo_Catalogo&catId={{catId}}">{{catName}}</a> / {{productName}}</div>
  <div class="product-detail">
    <div class="photo"><img src="{{productImgUrl}}" alt="{{productName}}" /></div>
    <div class="info">
      <span class="eyebrow">{{catName}}</span>
      <h1>{{productName}}</h1>
      <p class="price"><small>L</small> {{precioFmt}}</p>
      {{if agotado}}<span class="stock-line out"><i class="fas fa-times-circle"></i> {{stockLabel}}</span>{{endif agotado}}
      {{ifnot agotado}}<span class="stock-line"><i class="fas fa-check-circle"></i> {{stockLabel}}</span>{{endifnot agotado}}
      <p style="margin-top:1rem">{{productDsc}}</p>
      {{ifnot agotado}}
      <form class="add-form" method="post" action="index.php?page=Cart_Carretilla">
        <input type="hidden" name="xsftoken" value="{{cartToken}}" />
        <input type="hidden" name="accion" value="add" />
        <input type="hidden" name="productId" value="{{productId}}" />
        <input type="hidden" name="returnUrl" value="{{returnUrl}}" />
        <input type="hidden" name="irCarretilla" value="1" />
        <label for="cantidad">Cantidad</label>
        <input class="qty" type="number" id="cantidad" name="cantidad" value="1" min="1" max="{{maxCantidad}}" />
        <button type="submit" class="primary"><i class="fas fa-shopping-bag"></i> Agregar a la carretilla</button>
      </form>
      {{endifnot agotado}}
    </div>
  </div>
</div>
