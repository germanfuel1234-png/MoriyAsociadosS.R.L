<?php
$catalog = require __DIR__ . '/_data.php';
$base = '../';
$page_title = 'Equipos | Mori & Asociados S.R.L.';
$page_description = 'Catálogo de equipos de transporte industrial: elevadores, transportadores a banda, a malla, a rodillo, a cadena, equipos especiales y sistemas de transporte completos.';
include __DIR__ . '/../partials/header.php';
?>

<section>
  <div class="container">
    <div class="eyebrow">Catálogo</div>
    <h1 style="font-size:clamp(28px,4vw,40px);margin-bottom:14px;">Equipos de transporte industrial</h1>
    <p class="lead">Siete líneas de equipos desarrolladas a lo largo de más de 30 años, adaptables a cada proceso productivo.</p>
    <div class="grid grid-3">
      <?php foreach ($catalog as $slug => $cat):
        $thumb = $base . 'images/' . $cat['folder'] . '/' . rawurlencode($cat['images'][0]);
      ?>
      <a href="<?php echo $slug; ?>.php" class="card">
        <div class="card-img"><img src="<?php echo $thumb; ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>" loading="lazy"></div>
        <div class="card-body">
          <h3><?php echo htmlspecialchars($cat['title']); ?></h3>
          <p><?php echo htmlspecialchars($cat['desc']); ?></p>
          <span class="card-link">Ver fotos →</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
