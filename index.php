<?php
$base = '';
$page_title = 'Mori & Asociados S.R.L. | Equipos de Transporte Industrial';
$page_description = 'Desarrollo de maquinaria para la industria: elevadores, transportadores a banda, a malla, a rodillo, a cadena y equipos especiales. Más de 30 años de experiencia en San Martín, Buenos Aires.';
include __DIR__ . '/partials/header.php';
?>

<section class="hero">
  <div class="hero-collage" aria-hidden="true">
    <?php
    $collage = [
      ['elevadores/4.jpg','elevadores/1.jpg','especiales/TijeraHidraulicaTransportadorRodillo2.jpg','cadena/TRANSPORTADOR-PARA-PALLET-A-CADENA.jpg'],
      ['banda/TransportadorABanda6.jpg','AMalla/transporteAMalla7.jpg','sistemat/LINEA DE TRANSPORTE PARA CAJAS Y PACKS.jpg','elevadores/2.jpg'],
      ['rodillo/TRANSPORTADOR-A-RODILLOS-PARA-PALLETS-1.jpg','especiales/plato_de_giro_180_2.jpg','banda/TransportadorABanda7.jpg','rodillo/CURVA-A-RODILLOS-DE-GRAVEDAD-1.jpg'],
      ['AMalla/transporteAMalla1.jpg','sistemat/SISTEMA TRANSPORTADOR PARA ENVASAMIENTO 1.jpg','especiales/TransportadorDobleNible.jpg','cadena/TRANSPORTADOR-A-CADENA-CON-TRANSFERENCIA.jpg'],
    ];
    foreach ($collage as $i => $col):
      $dir = $i % 2 === 0 ? 'up' : 'down';
    ?>
    <div class="collage-col collage-<?php echo $dir; ?>">
      <?php for ($r = 0; $r < 2; $r++): foreach ($col as $img): ?>
        <img src="images/<?php echo url_path($img); ?>" alt="" loading="lazy">
      <?php endforeach; endfor; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="hero-overlay"></div>
  <div class="container hero-inner">
    <div class="eyebrow">Desde 1994 · San Martín, Buenos Aires</div>
    <h1>Desarrollo de maquinaria para el movimiento de materiales en tu industria</h1>
    <p>Diseñamos y fabricamos equipos de transporte a medida: elevadores, transportadores a banda, a malla, a rodillo, a cadena y sistemas especiales para plantas industriales.</p>
    <div class="btn-row">
      <a href="equipos/index.php" class="btn btn-primary">Ver equipos</a>
      <a href="https://wa.me/5491147136481" class="btn btn-outline" target="_blank" rel="noopener">Consultar por WhatsApp</a>
    </div>
    <div class="hero-meta">
      <span><strong>+30 años</strong> de trayectoria</span>
      <span><strong>7</strong> líneas de equipos</span>
      <span><strong>A medida</strong> según tu proceso</span>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="eyebrow">Qué hacemos</div>
    <h2>Soluciones para el movimiento de materiales</h2>
    <p class="lead">Mori y Asociados S.R.L. contribuye junto a sus clientes al desarrollo y aplicación de soluciones para el movimiento de cada proceso, en los distintos y variados rubros industriales, mediante una cooperación positiva y constructiva.</p>
    <div class="grid grid-2">
      <div class="card">
        <div class="card-body">
          <h3>Desarrollos</h3>
          <p>Resolvemos las necesidades de transporte y movimiento para su industria, sea a granel, compactos, cajas, botellas, envases, pallets o líneas de producción completas.</p>
          <a href="equipos/index.php" class="card-link">Ver equipos →</a>
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h3>Ingeniería</h3>
          <p>Nuestro departamento de ingeniería y desarrollo cuenta con personal especializado para brindar una respuesta confiable y efectiva a cada inquietud.</p>
          <a href="nosotros.php" class="card-link">Conocer más →</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section-soft">
  <div class="container">
    <div class="eyebrow">Equipos</div>
    <h2>Nuestras líneas de producto</h2>
    <p class="lead">Explorá las categorías de equipos que desarrollamos para tu planta.</p>
    <div class="grid grid-4">
      <?php
      $cats = [
        ['elevadores', 'Elevadores', 'elevadores/4.jpg'],
        ['transporte-a-banda', 'Transporte a Banda', 'banda/TransportadorABanda8.jpg'],
        ['transporte-a-malla', 'Transporte a Malla', 'AMalla/transporteAMalla2.jpg'],
        ['sistema-de-transporte', 'Sistema de Transporte', 'sistemat/SISTEMA DE TRANSPORTE PARA MASA.JPG'],
      ];
      foreach ($cats as $c):
      ?>
      <a href="equipos/<?php echo $c[0]; ?>.php" class="card">
        <div class="card-img"><img src="images/<?php echo url_path($c[2]); ?>" alt="<?php echo $c[1]; ?>" loading="lazy"></div>
        <div class="card-body"><h3><?php echo $c[1]; ?></h3></div>
      </a>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:24px;"><a href="equipos/index.php" class="card-link">Ver las 7 categorías completas →</a></p>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
