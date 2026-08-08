<?php
$admin = admin_actual();
$admin_page = basename($_SERVER['PHP_SELF']);

$admin_nav = [
    'index.php'       => ['Resumen', '◧'],
    'solicitudes.php' => ['Solicitudes', '✉'],
    'servicios.php'   => ['Servicios', '⚙'],
    'proyectos.php'   => ['Proyectos', '▣'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($admin_title) ? htmlspecialchars($admin_title) . ' — Panel Soft MYE' : 'Panel Soft MYE' ?></title>
<meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-shell">
  <aside class="admin-sidebar">
    <a href="index.php" class="admin-brand">
      <img src="assets/img/myelogo.png" alt="Soft MYE" class="brand-logo">
      <span>Soft MYE<small>Panel administrativo</small></span>
    </a>
    <nav class="admin-nav">
      <?php foreach ($admin_nav as $href => [$label, $icon]): ?>
        <a href="<?= $href ?>" class="<?= $admin_page === $href ? 'is-active' : '' ?>">
          <span class="ico"><?= $icon ?></span><?= $label ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <a href="../index.php" class="admin-view-site" target="_blank">↗ Ver sitio web</a>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <h1><?= isset($admin_title) ? htmlspecialchars($admin_title) : 'Panel' ?></h1>
      <div class="admin-user">
        <span><?= htmlspecialchars($admin['nombre']) ?></span>
        <a href="logout.php" class="btn btn--ghost btn--sm">Cerrar sesión</a>
      </div>
    </header>
    <main class="admin-content">
