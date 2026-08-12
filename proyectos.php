<?php
$page_title = 'Proyectos';
$page_description = 'Proyectos realizados por Soft MYE: portales institucionales, apps móviles, e-commerce y sistemas a medida.';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

try {
    $pdo = get_pdo();
    $stmt = $pdo->query('SELECT * FROM proyectos WHERE activo = 1 ORDER BY orden ASC, id DESC');
    $proyectos = $stmt->fetchAll();
    foreach ($proyectos as &$p) {
        $p['stack'] = array_filter(array_map('trim', explode(',', $p['stack'])));
    }
    unset($p);
} catch (PDOException $e) {
    // Si la base de datos no está disponible, se usa el catálogo de respaldo.
    require_once __DIR__ . '/includes/data.php';
}

$categorias = array_unique(array_column($proyectos, 'categoria'));
sort($categorias);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero bg-surface">
  <div class="container">
    <span class="eyebrow">Casos de estudio</span>
    <h1>Proyectos que hemos llevado de la idea a producción.</h1>
    <p>Una muestra representativa de nuestro trabajo con personas, pymes e instituciones.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filters" id="filters">
      <button class="filter-btn is-active" data-filter="todos">Todos</button>
      <?php foreach ($categorias as $cat): ?>
        <button class="filter-btn" data-filter="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="grid grid--3" id="projectGrid">
      <?php foreach ($proyectos as $p): ?>
        <div class="card project-card reveal" data-category="<?= htmlspecialchars($p['categoria']) ?>">
     <div class="project-thumb">
    <?php if (!empty($p['imagen'])): ?>

        <img
            src="<?= htmlspecialchars($p['imagen']) ?>"
            alt="<?= htmlspecialchars($p['nombre']) ?>"
            loading="lazy"
        >

    <?php else: ?>

        <div class="project-thumb-placeholder">
            <?= htmlspecialchars($p['nombre']) ?>
        </div>

    <?php endif; ?>
</div>
          <span class="tag"><?= htmlspecialchars($p['categoria']) ?> · <?= htmlspecialchars($p['anio']) ?></span>
          <h3 style="font-size:18px;"><?= htmlspecialchars($p['nombre']) ?></h3>
          <p><?= htmlspecialchars($p['resumen']) ?></p>
          <div class="project-meta">
            <div class="stack">
              <?php foreach ($p['stack'] as $tech): ?>
                <span><?= htmlspecialchars($tech) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <p id="emptyState" hidden style="text-align:center;padding:40px 0;">No hay proyectos en esta categoría todavía.</p>
  </div>
</section>

<section class="section bg-surface">
  <div class="container" style="text-align:center;">
    <h2 style="max-width:28ch;margin:0 auto 18px;">¿Quieres ver tu proyecto en esta lista?</h2>
    <a href="contacto.php" class="btn btn--primary">Empezar mi proyecto</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
