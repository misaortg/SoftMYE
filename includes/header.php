<?php
require_once __DIR__ . '/config.php';
$page = current_page();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' . SITE_NAME : SITE_NAME . ' — ' . SITE_SLOGAN ?></title>
<meta name="description" content="<?= isset($page_description) ? htmlspecialchars($page_description) : 'Soft MYE desarrolla páginas web, aplicaciones móviles y sistemas a la medida para personas, pymes e instituciones.' ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site-header" id="siteHeader">
  <div class="container nav">
    <a href="index.php" class="brand">
    <a href="index.php" class="brand">
      <img src="assets/img/myelogo.png" alt="Soft MYE" class="brand-logo">
      <span>Soft MYE<small>Solución tecnológica en tus manos</small></span>
    </a>

    <nav class="nav-links" id="navLinks">
      <?php foreach ($nav_items as $href => $label): ?>
        <a href="<?= $href ?>" class="<?= $page === $href ? 'is-active' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="nav-cta">
      <a href="proyectos.php" class="btn btn--ghost">Ver proyectos</a>
      <a href="contacto.php" class="btn btn--primary">Solicitar cotización</a>
      <button class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
