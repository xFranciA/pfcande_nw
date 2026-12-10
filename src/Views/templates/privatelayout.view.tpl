<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{SITE_TITLE}}</title>
  <link rel="icon" type="image/png" href="{{BASE_DIR}}/public/imgs/brand/logo.png">
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="{{BASE_DIR}}/public/css/appstyle.css?v=7" />
  <link rel="stylesheet" href="{{BASE_DIR}}/public/css/cande.css?v=7" />
</head>
<body>
  <header class="site-header">
    <input type="checkbox" class="menu_toggle" id="menu_toggle" />
    <label for="menu_toggle" class="menu_toggle_icon">
      <div class="hmb dgn pt-1"></div>
      <div class="hmb hrz"></div>
      <div class="hmb dgn pt-2"></div>
    </label>
    <a class="brand" href="index.php"><img src="{{BASE_DIR}}/public/imgs/brand/logo.png" alt="Logo CANDE" /><span>CANDE<small>Velas artesanales</small></span></a>
    <nav id="menu">
      <ul>
        <li><a href="index.php?page={{PRIVATE_DEFAULT_CONTROLLER}}"><i class="fas fa-home"></i>&nbsp;Inicio</a></li>
        <li><a href="index.php?page=Catalogo_Catalogo"><i class="fas fa-store"></i>&nbsp;Catálogo</a></li>
        {{foreach NAVIGATION}}
            <li><a href="{{nav_url}}">{{nav_label}}</a></li>
        {{endfor NAVIGATION}}
        <li><a href="index.php?page=sec_logout"><i class="fas fa-sign-out-alt"></i>&nbsp;Salir</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <a class="cart-link" href="index.php?page=Cart_Carretilla" title="Carretilla de compra"><i class="fas fa-shopping-bag"></i>{{if CART_COUNT}}<span class="cart-badge">{{CART_COUNT}}</span>{{endif CART_COUNT}}</a>
      {{with login}}
      <a class="user-chip" href="index.php?page=Transacciones_MisCompras" title="Mis compras"><i class="far fa-user"></i><span>{{userName}}</span></a>
      {{endwith login}}
    </div>
  </header>
  <main>
    {{{page_content}}}
  </main>
  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <h4>CANDE · Velas Artesanales</h4>
        <p>Velas de soja hechas con amor. Aromas que inspiran, calman y transforman tu espacio.</p>
      </div>
      <div>
        <h4>Visítanos</h4>
        <p><i class="fas fa-map-marker-alt"></i>&nbsp;La Esperanza, Intibucá, Honduras</p>
              </div>
      <div>
        <h4>Síguenos</h4>
        <p><a href="https://www.instagram.com/candevelasart/" target="_blank" rel="noopener"><i class="fab fa-instagram"></i>&nbsp;@candevelasart</a></p>
        <p><a href="https://www.tiktok.com/@cande_nico" target="_blank" rel="noopener"><i class="fab fa-tiktok"></i>&nbsp;@cande_nico</a></p>
      </div>
    </div>
    <div class="footer-legal">Todos los Derechos Reservados {{~CURRENT_YEAR}} &copy; CANDE Velas Artesanales</div>
  </footer>
</body>
</html>
