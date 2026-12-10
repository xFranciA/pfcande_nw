<div class="page">
  <span class="eyebrow">Catálogo</span>
  <h1>{{categoriaActual}}</h1>
  <div class="catalog-layout">
    <aside class="catalog-side">
      <h4>Categorías</h4>
      <div class="side-list">
        <a class="{{todasActiva}}" href="index.php?page=Catalogo_Catalogo&texto={{texto}}&orden={{orden}}">Todo</a>
        {{foreach categories}}
        <a class="{{activa}}" href="index.php?page=Catalogo_Catalogo&catId={{catId}}">{{catName}} <span class="muted">{{productos}}</span></a>
        {{endfor categories}}
      </div>
    </aside>
    <section>
      <form class="catalog-tools" method="get" action="index.php">
        <input type="hidden" name="page" value="Catalogo_Catalogo" />
        <input type="hidden" name="catId" value="{{catId}}" />
        <input type="search" name="texto" value="{{texto}}" placeholder="Buscar velas o aromas…" aria-label="Buscar" />
        <select name="orden" aria-label="Ordenar por">
          <option value="recientes" {{orden_recientes}}>Más recientes</option>
          <option value="precio_asc" {{orden_precio_asc}}>Precio: menor a mayor</option>
          <option value="precio_desc" {{orden_precio_desc}}>Precio: mayor a menor</option>
          <option value="nombre" {{orden_nombre}}>Nombre</option>
        </select>
        <button type="submit" class="primary"><i class="fas fa-search"></i> Buscar</button>
      </form>
      <p class="muted small">{{totalProductos}} resultado(s)</p>
      {{if hayProductos}}
      <div class="product-grid">
        {{foreach productos}}
        {{include catalogo/productcard}}
        {{endfor productos}}
      </div>
      <div class="pagination-wrap">{{pagination}}</div>
      {{endif hayProductos}}
      {{ifnot hayProductos}}
      <div class="empty">
        <i class="fas fa-search"></i>
        <h3>No encontramos productos</h3>
        <p class="muted">Pruebe con otra búsqueda o categoría.</p>
        <a class="btn-cande" href="index.php?page=Catalogo_Catalogo">Ver todo el catálogo</a>
      </div>
      {{endifnot hayProductos}}
    </section>
  </div>
</div>
