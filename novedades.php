<?php
$base = '';
$page_title = 'Novedades | Mori & Asociados S.R.L.';
$page_description = 'Novedades de Mori & Asociados: videos de nuestros equipos en funcionamiento y galería de imágenes de obras realizadas.';
include __DIR__ . '/partials/header.php';

$galeria = ['030.jpg','12 009.jpg','DILEXIS SAN JUAN 11-06-09 003.jpg','DILEXIS SAN JUAN 11-06-09 005.jpg','IMG_0022.JPG','IMG_0057.JPG','Imagen 110.jpg','JOHNSON 003.jpg','JOHNSON 006.jpg','JOHNSON PILAR 1-11-10 004.jpg','JOHNSON PILAR 1-11-10 005.jpg','fabrimatica 004.jpg'];
?>

<section>
  <div class="container">
    <div class="eyebrow">Novedades</div>
    <h1 style="font-size:clamp(28px,4vw,38px);margin-bottom:20px;">Novedades</h1>

    <div class="tabs">
      <a href="#videos" class="tab-link active">Videos</a>
      <a href="#imagenes" class="tab-link">Imágenes</a>
    </div>

    <div id="videos" style="margin-bottom:56px;">
      <h2>Videos</h2>
      <p class="lead">Elevador de tubos en funcionamiento. El video original del sitio 2018 no pudo recuperarse del archivo histórico; en cuanto el cliente nos facilite el material, se incorpora aquí.</p>
      <div class="card" style="max-width:480px;">
        <div class="card-img" style="display:flex;align-items:center;justify-content:center;background:var(--ink);color:#fff;">
          <span style="font-size:14px;color:#9fc2cf;">Video "Elevador de Tubos" — pendiente de carga</span>
        </div>
      </div>
    </div>

    <div id="imagenes">
      <h2>Imágenes</h2>
      <p class="lead">Obras realizadas en distintas plantas e instalaciones.</p>
      <div class="gallery">
        <?php foreach ($galeria as $img): $src = 'images/galeria/' . rawurlencode($img); ?>
        <a href="<?php echo $src; ?>" data-lightbox>
          <img src="<?php echo $src; ?>" alt="Obra realizada por Mori y Asociados" loading="lazy">
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
