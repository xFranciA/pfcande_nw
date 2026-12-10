<div class="page">
  <div class="form-card wide">
    <span class="eyebrow">Productos</span>
    <h2>{{modeDsc}}</h2>
    {{if hasErrors}}
    <div class="alert error-box">{{foreach errors}}<div>{{error}}</div>{{endfor errors}}</div>
    {{endif hasErrors}}
    <form action="{{action}}" method="post" enctype="multipart/form-data">
      <input type="hidden" name="productId" value="{{productId}}" />
      <input type="hidden" name="xsftoken" value="{{xsftoken}}" />
      <div class="form-row">
        <label for="productName">Nombre</label>
        <input {{readonly}} type="text" name="productName" value="{{productName}}" id="productName" maxlength="255" required />
      </div>
      <div class="form-row">
        <label for="catId">Categoría</label>
        <select {{disabled}} name="catId" id="catId">
          {{foreach categories}}
          <option value="{{catId}}" {{selected}}>{{catName}}</option>
          {{endfor categories}}
        </select>
      </div>
      <div class="form-row">
        <label for="productDsc">Descripción</label>
        <textarea {{readonly}} name="productDsc" id="productDsc" rows="4">{{productDsc}}</textarea>
      </div>
      <div class="form-two">
        <div class="form-row">
          <label for="productPrice">Precio (L, ISV incluido)</label>
          <input {{readonly}} type="number" step="0.01" min="0.01" name="productPrice" value="{{productPrice}}" id="productPrice" />
        </div>
        <div class="form-row">
          <label for="productStock">Inventario / cupos</label>
          <input {{readonly}} type="number" min="0" name="productStock" value="{{productStock}}" id="productStock" />
        </div>
      </div>
      <div class="form-row">
        <label for="productImg">Imagen (JPG, PNG o WEBP, máximo 2 MB)</label>
        {{if productId}}<img class="img-actual" src="{{productImgUrl}}" alt="Imagen actual" />{{endif productId}}
        {{ifnot readonly}}<input type="file" name="productImg" id="productImg" accept="image/jpeg,image/png,image/webp" />{{endifnot readonly}}
      </div>
      <div class="form-row">
        <label for="productStatus">Estado</label>
        <select {{disabled}} name="productStatus" id="productStatus">
          <option value="ACT" {{status_ACT}}>Activo</option>
          <option value="INA" {{status_INA}}>Inactivo</option>
        </select>
      </div>
      <div class="form-actions">
        <button type="button" id="btnCancelar">Cancelar</button>
        {{if showGuardar}}
        <button class="primary" type="submit">{{if readonly}}Confirmar{{endif readonly}}{{ifnot readonly}}Guardar{{endifnot readonly}}</button>
        {{endif showGuardar}}
      </div>
    </form>
  </div>
</div>
<script>
  document.getElementById("btnCancelar").addEventListener("click", function (e) {
    e.preventDefault();
    window.location.assign("index.php?page=Mnt-Products-ProductList");
  });
</script>
