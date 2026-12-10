<div class="page">
  <div class="section-head">
    <div><span class="eyebrow">Administración</span><h1 style="margin:0">Trabajar con Productos</h1></div>
    {{if create}}
    <a class="btn-cande primary" href="index.php?page=Mnt-Products-ProductForm&mode=INS"><i class="fas fa-plus"></i> Nuevo producto</a>
    {{endif create}}
  </div>
  <div class="table-wrap">
    <table class="cande-table">
      <thead>
        <tr>
          <th>Id</th>
          <th></th>
          <th>Producto</th>
          <th>Categoría</th>
          <th class="num">Precio</th>
          <th class="num">Inventario</th>
          <th>Estado</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        {{foreach products}}
        <tr>
          <td>{{productId}}</td>
          <td><img class="mini" src="{{productImgUrl}}" alt="" /></td>
          <td>{{productName}}</td>
          <td>{{catName}}</td>
          <td class="num">L {{precioFmt}}</td>
          <td class="num">{{productStock}}</td>
          <td>{{if activo}}<span class="badge act">Activo</span>{{endif activo}}{{ifnot activo}}<span class="badge ina">Inactivo</span>{{endifnot activo}}</td>
          <td style="white-space:nowrap">
            {{if ~read}}
            <a class="row-action" href="index.php?page=Mnt-Products-ProductForm&mode=DSP&productId={{productId}}">Ver</a>
            {{endif ~read}}
            {{if ~update}}
            <a class="row-action" href="index.php?page=Mnt-Products-ProductForm&mode=UPD&productId={{productId}}">Editar</a>
            {{endif ~update}}
            {{if ~delete}}
            <a class="row-action" href="index.php?page=Mnt-Products-ProductForm&mode=DEL&productId={{productId}}">Desactivar</a>
            {{endif ~delete}}
          </td>
        </tr>
        {{endfor products}}
      </tbody>
    </table>
  </div>
</div>
