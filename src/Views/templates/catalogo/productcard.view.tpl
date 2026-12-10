<article class="product-card">
  <a class="thumb" href="index.php?page=Catalogo_Producto&productId={{productId}}">
    <img src="{{productImgUrl}}" alt="{{productName}}" loading="lazy" />
    {{if agotado}}<span class="tag out">{{stockLabel}}</span>{{endif agotado}}
    {{ifnot agotado}}<span class="tag">{{stockLabel}}</span>{{endifnot agotado}}
  </a>
  <div class="body">
    <span class="cat">{{catName}}</span>
    <h3><a href="index.php?page=Catalogo_Producto&productId={{productId}}">{{productName}}</a></h3>
    <p class="desc">{{productDscShort}}</p>
    <div class="foot">
      <span class="price"><small>L</small> {{precioFmt}}</span>
      {{ifnot agotado}}
      <form method="post" action="index.php?page=Cart_Carretilla">
        <input type="hidden" name="xsftoken" value="{{~cartToken}}" />
        <input type="hidden" name="accion" value="add" />
        <input type="hidden" name="productId" value="{{productId}}" />
        <input type="hidden" name="cantidad" value="1" />
        <input type="hidden" name="returnUrl" value="{{~returnUrl}}" />
        <button type="submit" class="small primary" title="Agregar a la carretilla"><i class="fas fa-plus"></i> Agregar</button>
      </form>
      {{endifnot agotado}}
      {{if agotado}}<button class="small" disabled>No disponible</button>{{endif agotado}}
    </div>
  </div>
</article>
