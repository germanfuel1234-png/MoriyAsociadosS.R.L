<?php
// Incluido desde cada archivo equipos/<slug>.php, que define $slug antes del include.
$catalog = require __DIR__ . '/_data.php';
if (!isset($slug) || !isset($catalog[$slug])) {
  http_response_code(404);
  die('Categoría no encontrada.');
}
$cat = $catalog[$slug];
$base = '../';
$page_title = $cat['title'] . ' | Mori & Asociados S.R.L.';
$page_description = $cat['desc'];
include __DIR__ . '/../partials/header.php';
?>

<section>
  <div class="container">
    <div class="eyebrow"><a href="index.php" style="color:var(--brand);">Equipos</a> / <?php echo htmlspecialchars($cat['title']); ?></div>
    <h1 style="font-size:clamp(28px,4vw,38px);margin-bottom:14px;"><?php echo htmlspecialchars($cat['title']); ?></h1>
    <p class="lead"><?php echo htmlspecialchars($cat['desc']); ?></p>
    <div class="gallery">
      <?php foreach ($cat['images'] as $img):
        $src = $base . 'images/' . $cat['folder'] . '/' . rawurlencode($img);
      ?>
      <a href="<?php echo $src; ?>" data-lightbox>
        <img src="<?php echo $src; ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>" loading="lazy">
      </a>
      <?php endforeach; ?>
    </div>
    <div style="margin-top:36px;">
      <a href="../contacto.php" class="btn btn-primary" style="background:var(--brand);color:#fff;">Consultar sobre <?php echo htmlspecialchars($cat['title']); ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
