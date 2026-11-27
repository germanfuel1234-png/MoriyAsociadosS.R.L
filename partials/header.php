<?php
// $page_title, $page_description y $base deben estar definidos antes de incluir este archivo.
// $base = ruta relativa a la raíz del sitio ('' para páginas en la raíz, '../' para subcarpetas)
if (!isset($base)) { $base = ''; }

if (!function_exists('url_path')) {
  // Codifica cada segmento de una ruta relativa sin tocar las barras "/" que la separan.
  function url_path(string $path): string {
    return implode('/', array_map('rawurlencode', explode('/', $path)));
  }
}

// Catálogo de equipos, para armar el submenú de navegación.
$nav_equipos = require __DIR__ . '/../equipos/_data.php';
?>
<!DOCTYPE html>
<html lang="es-AR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
<meta property="og:type" content="website">
<meta property="og:image" content="<?php echo $base; ?>images/logo/logo.png">
<link rel="icon" href="<?php echo $base; ?>images/logo/logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $base; ?>css/styles.css">
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Mori & Asociados S.R.L.",
  "description": "Fabricación de equipos de transporte industrial: elevadores, transportadores a banda, a malla, a rodillo, a cadena y equipos especiales.",
  "image": "<?php echo $base; ?>images/logo/logo.png",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Av. San Martín 1248",
    "addressLocality": "San Martín",
    "addressRegion": "Buenos Aires",
    "addressCountry": "AR"
  },
  "telephone": "+54-11-4713-6481"
}
</script>
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a href="<?php echo $base; ?>index.php" class="brand">
      <img src="<?php echo $base; ?>images/logo/logo.png" alt="Mori & Asociados S.R.L." height="44">
    </a>
    <button class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" id="mainNav">
      <a href="<?php echo $base; ?>index.php">Inicio</a>
      <a href="<?php echo $base; ?>nosotros.php">Nosotros</a>
      <div class="nav-dropdown">
        <a href="<?php echo $base; ?>equipos/index.php" class="nav-dropdown-toggle">Equipos <span class="caret">▾</span></a>
        <div class="nav-dropdown-menu">
          <?php foreach ($nav_equipos as $slug => $cat): ?>
          <a href="<?php echo $base; ?>equipos/<?php echo $slug; ?>.php"><?php echo htmlspecialchars($cat['title']); ?></a>
          <?php endforeach; ?>
          <a href="<?php echo $base; ?>equipos/index.php" class="nav-dropdown-all">Ver todos →</a>
        </div>
      </div>
      <a href="<?php echo $base; ?>novedades.php">Novedades</a>
      <a href="<?php echo $base; ?>ubicacion.php">Ubicación</a>
      <a href="<?php echo $base; ?>contacto.php" class="nav-cta">Contacto</a>
    </nav>
  </div>
</header>
