<?php
$base = '';
$page_title = '¡Gracias! | Mori & Asociados S.R.L.';
$page_description = 'Tu mensaje se envió correctamente. Mori & Asociados S.R.L. te va a responder a la brevedad.';
include __DIR__ . '/partials/header.php';
?>

<section style="padding:110px 0;">
  <div class="container" style="display:flex;justify-content:center;">
    <div class="thanks-card">
      <div class="thanks-icon" aria-hidden="true">✓</div>
      <h1>¡Gracias!</h1>
      <p>Tu mensaje se envió correctamente.<br>Te vamos a responder a la brevedad.</p>
      <div class="btn-row" style="justify-content:center;">
        <a href="index.php" class="btn btn-primary" style="background:var(--brand);color:#fff;">← Volver al inicio</a>
        <a href="https://wa.me/5491147136481" target="_blank" rel="noopener" class="btn btn-outline" style="border-color:var(--line);color:var(--ink);">Escribir por WhatsApp</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
