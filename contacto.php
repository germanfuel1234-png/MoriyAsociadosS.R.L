<?php
$base = '';
$page_title = 'Contacto | Mori & Asociados S.R.L.';
$page_description = 'Contactate con Mori & Asociados S.R.L. para consultar sobre equipos de transporte industrial.';
include __DIR__ . '/partials/header.php';

$status = isset($_GET['enviado']) ? $_GET['enviado'] : null;
?>

<section>
  <div class="container">
    <div class="eyebrow">Contacto</div>
    <h1 style="font-size:clamp(28px,4vw,38px);margin-bottom:20px;">Hablemos de tu proyecto</h1>

    <?php if ($status === 'limite'): ?>
      <div class="alert alert-error">Ya enviaste un mensaje hace unos segundos. Esperá un momento antes de volver a intentar.</div>
    <?php elseif ($status === 'error'): ?>
      <div class="alert alert-error">No pudimos enviar tu mensaje. Probá de nuevo o escribinos directo a <a href="mailto:mori@morisrl.com.ar">mori@morisrl.com.ar</a>.</div>
    <?php endif; ?>

    <div class="contact-wrap">
      <div>
        <p class="lead">Completá el formulario y te respondemos a la brevedad, o escribinos directo por WhatsApp.</p>
        <ul class="info-list">
          <li><span class="info-icon">📍</span><div>Av. San Martín 1248, San Martín, Buenos Aires</div></li>
          <li><span class="info-icon">☎</span><div><a href="tel:+541147136481">4713-6481</a> · <a href="tel:+541147530487">4753-0487</a></div></li>
          <li><span class="info-icon">✉</span><div><a href="mailto:mori@morisrl.com.ar">mori@morisrl.com.ar</a></div></li>
        </ul>
        <a href="https://wa.me/5491147136481" target="_blank" rel="noopener" class="btn btn-primary" style="background:#25D366;color:#fff;margin-top:22px;">Escribir por WhatsApp</a>
      </div>

      <form class="contact-form" action="contacto-enviar.php" method="post">
        <div class="form-row">
          <div>
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" required>
          </div>
          <div>
            <label for="email">Correo electrónico *</label>
            <input type="email" id="email" name="email" required>
          </div>
        </div>
        <div>
          <label for="asunto">Asunto *</label>
          <input type="text" id="asunto" name="asunto" required>
        </div>
        <div>
          <label for="mensaje">Mensaje *</label>
          <textarea id="mensaje" name="mensaje" required></textarea>
        </div>
        <!-- Honeypot anti-spam (campo oculto, los bots lo completan, las personas no lo ven) -->
        <div style="position:absolute;left:-9999px;" aria-hidden="true">
          <label for="sitio_web">No completar este campo</label>
          <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary" style="background:var(--brand);color:#fff;border:0;cursor:pointer;">Enviar mensaje</button>
        <p class="form-note">Todos los campos con asterisco (*) son obligatorios.</p>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
