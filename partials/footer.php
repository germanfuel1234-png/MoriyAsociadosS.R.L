<?php
if (!isset($base)) { $base = ''; }
// Pendiente: reemplazar '#' por las URLs reales cuando el cliente confirme/cree los perfiles.
$social = [
  'Facebook'  => '#',
  'Instagram' => '#',
  'LinkedIn'  => '#',
  'YouTube'   => '#',
];
?>
<footer class="site-footer">
  <div class="container footer-inner">
    <div class="footer-col">
      <img src="<?php echo $base; ?>images/logo/logo.png" alt="Mori & Asociados S.R.L." height="38">
      <p>Desarrollo de maquinaria para la industria. Aportando calidad y servicio en el movimiento de materiales desde 1994.</p>
      <div class="footer-socials">
        <a href="<?php echo $social['Facebook']; ?>" class="social-icon" aria-label="Facebook" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h11.04V14.706h-3.04v-3.62h3.04V8.49c0-3.007 1.835-4.646 4.52-4.646 1.286 0 2.39.095 2.713.138v3.144h-1.862c-1.46 0-1.742.694-1.742 1.712v2.246h3.48l-.453 3.62h-3.027V24h5.936C23.207 24 24 23.227 24 22.271V1.729C24 .774 23.207 0 22.225 0z"/></svg>
        </a>
        <a href="<?php echo $social['Instagram']; ?>" class="social-icon" aria-label="Instagram" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
        </a>
        <a href="<?php echo $social['LinkedIn']; ?>" class="social-icon" aria-label="LinkedIn" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
        </a>
        <a href="<?php echo $social['YouTube']; ?>" class="social-icon" aria-label="YouTube" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.546 15.568V8.432L15.818 12l-6.272 3.568z"/></svg>
        </a>
      </div>
    </div>
    <div class="footer-col">
      <h3>Contacto</h3>
      <p>Av. San Martín 1248, San Martín<br>Buenos Aires, Argentina</p>
      <p><a href="tel:+541147136481">Tel: 4713-6481</a><br><a href="tel:+541147530487">4753-0487</a></p>
      <p><a href="mailto:mori@morisrl.com.ar">mori@morisrl.com.ar</a></p>
    </div>
    <div class="footer-col">
      <h3>Secciones</h3>
      <a href="<?php echo $base; ?>equipos/index.php">Equipos</a>
      <a href="<?php echo $base; ?>novedades.php">Novedades</a>
      <a href="<?php echo $base; ?>ubicacion.php">Ubicación</a>
      <a href="<?php echo $base; ?>contacto.php">Contacto</a>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <span>
        &copy; <?php echo date('Y'); ?> Mori &amp; Asociados S.R.L.
        <a href="https://germanrodriguez.ar" target="_blank" rel="noopener noreferrer"
           class="gr-badge" aria-label="Sitio desarrollado por Rodríguez Germán">
          <span class="gr-badge__code">&lt;/&gt;</span>
          <span class="gr-badge__name">GR</span>
        </a>
      </span>
      <a href="<?php echo $base; ?>privacidad.php">Aviso legal y privacidad</a>
    </div>
  </div>
</footer>

<a href="https://wa.me/5491147136481?text=Hola%2C%20quiero%20consultar%20sobre%20sus%20equipos"
   class="whatsapp-float" target="_blank" rel="noopener" aria-label="Escribinos por WhatsApp">
  <svg viewBox="0 0 24 24" width="30" height="30" fill="#fff" aria-hidden="true">
    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.32 4.96L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.86 9.86 0 0 0 12.04 2zm5.8 14.07c-.24.68-1.4 1.33-1.93 1.37-.52.05-1.03.24-3.46-.72-2.93-1.16-4.78-4.16-4.93-4.35-.14-.19-1.17-1.56-1.17-2.98 0-1.42.74-2.11 1.01-2.4.26-.29.57-.36.76-.36.19 0 .38 0 .55.01.17.01.41-.07.64.49.24.58.82 2 .89 2.15.07.15.12.33.02.52-.1.19-.15.31-.29.48-.14.17-.3.37-.43.5-.14.14-.29.3-.12.59.17.29.74 1.22 1.59 1.98 1.1.98 2.02 1.28 2.31 1.43.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.64-.14.26.1 1.67.79 1.95.93.29.14.48.21.55.33.07.12.07.69-.17 1.37z"/>
  </svg>
</a>

<script src="<?php echo $base; ?>js/main.js"></script>
</body>
</html>
