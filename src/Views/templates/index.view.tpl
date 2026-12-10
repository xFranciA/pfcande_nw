<section class="hero-cande">
  <div class="hero-inner">
    <div>
      <span class="eyebrow">Velas artesanales de soja · La Esperanza, Intibucá</span>
      <h1>Aromas que inspiran, <em>calman</em> y transforman tu espacio</h1>
      <p class="lead">Cada vela CANDE se moldea, pinta y empaca a mano.</p>
      <div class="hero-cta">
        <a class="btn-cande primary" href="index.php?page=Catalogo_Catalogo"><i class="fas fa-store"></i> Ver catálogo</a>
      </div>
    </div>
    <div class="hero-photo">
      <img src="public/imgs/home/aromas.jpg" alt="Vela CANDE en frasco de vidrio" />
    </div>
  </div>
</section>
<section class="section story">
  <div class="story-photos">
    <img class="story-main" src="public/imgs/home/proceso.jpg" alt="Elaboración de velas CANDE" />
    <img class="story-second" src="public/imgs/home/ferias.jpg" alt="CANDE en feria" />
  </div>
  <div class="story-text">
    <span class="eyebrow">Hechas a mano con amor</span>
    <h2>Cada vela nace en nuestro taller</h2>
    <p>Fundimos, aromatizamos y pintamos cada pieza con cera de soja natural, cuidando cada pequeño detalle.</p>
    <ul class="story-list">
      <li><i class="fas fa-leaf"></i>Velas naturales de soya, no tóxicas y ecológicas</li>
      <li><i class="fas fa-gift"></i>Personalizadas para regalos y eventos especiales</li>
      <li><i class="fas fa-spa"></i>Aromas naturales que crean un ambiente acogedor</li>
    </ul>
    <a class="btn-cande" href="https://www.instagram.com/candevelasart/" target="_blank" rel="noopener"><i class="fab fa-instagram"></i> @candevelasart</a>
  </div>
</section>
<section class="section">
  <div class="section-head">
    <h2>Novedades</h2>
    <a class="btn-cande small" href="index.php?page=Catalogo_Catalogo">Ver todo <i class="fas fa-arrow-right"></i></a>
  </div>
  <div class="product-grid">
    {{foreach destacados}}
    {{include catalogo/productcard}}
    {{endfor destacados}}
  </div>
</section>
