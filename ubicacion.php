<?php
$base = '';
$page_title = 'Ubicación | Mori & Asociados S.R.L.';
$page_description = 'Mori & Asociados S.R.L. - Av. San Martín 1248, San Martín, Buenos Aires.';
include __DIR__ . '/partials/header.php';
?>

<section>
  <div class="container">
    <div class="eyebrow">Ubicación</div>
    <h1 style="font-size:clamp(28px,4vw,38px);margin-bottom:20px;">Dónde estamos</h1>
    <div class="grid grid-2" style="align-items:start;">
      <ul class="info-list">
        <li>
          <span class="info-icon">📍</span>
          <div><strong>Dirección</strong><br>Av. San Martín 1248, San Martín<br>Buenos Aires, Argentina</div>
        </li>
        <li>
          <span class="info-icon">☎</span>
          <div><strong>Teléfonos</strong><br><a href="tel:+541147136481">4713-6481</a> · <a href="tel:+541147530487">4753-0487</a></div>
        </li>
        <li>
          <span class="info-icon">✉</span>
          <div><strong>Email</strong><br><a href="mailto:mori@morisrl.com.ar">mori@morisrl.com.ar</a></div>
        </li>
      </ul>
      <div class="map-frame">
        <iframe
          src="https://www.google.com/maps?q=Av.+San+Mart%C3%ADn+1248,+San+Mart%C3%ADn,+Buenos+Aires&output=embed"
          loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
