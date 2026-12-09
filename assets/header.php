<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$modules = [
  'index.php'       => 'Inicio / Buscador',
  'certificado.php' => 'Certificados',
  'separadores.php' => 'Separadores',
  'conferencia.php' => 'Conferencias',
  'flyers.php'      => 'Flyers',
  'cuadros.php'     => 'Cuadros'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle ?? 'Estudio Gráfico Modular'); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Great+Vibes&family=Inter:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;0,700;1,600&family=Montserrat:wght@600;700;800&family=Oswald:wght@500;700&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <link rel="stylesheet" href="assets/studio.css" />
</head>
<body>
  <div class="toast-banner" id="toastBanner">Listo</div>
  <nav class="module-navbar">
    <a href="index.php" class="nav-brand">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
      <span>Estudio Gráfico PHP</span>
    </a>
    <div class="nav-links">
      <?php foreach ($modules as $file => $label): ?>
        <a href="<?php echo $file; ?>" class="nav-pill <?php echo ($currentPage === $file) ? 'active' : ''; ?>">
          <?php echo $label; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </nav>
