<?php
$page_title = 'Servicios';
$page_description = 'Catálogo de servicios de Soft MYE: páginas web, apps móviles, sistemas a medida, e-commerce, plataformas institucionales, soporte y consultoría.';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

try {
    $pdo = get_pdo();
    $stmt = $pdo->query('SELECT * FROM servicios WHERE activo = 1 ORDER BY orden ASC, id ASC');
    $servicios = $stmt->fetchAll();
    foreach ($servicios as &$s) {
        $s['incluye'] = array_filter(array_map('trim', explode("\n", $s['incluye'])));
    }
    unset($s);
} catch (PDOException $e) {
    // Si la base de datos no está disponible, se usa el catálogo de respaldo.
    require_once __DIR__ . '/includes/data.php';
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero bg-surface">
  <div class="container">
    <span class="eyebrow">Catálogo de servicios</span>
    <h1>Un servicio para cada etapa del crecimiento digital de tu negocio.</h1>
    <p>Desde una página informativa hasta un sistema institucional a medida: cada servicio sigue el mismo proceso de calidad, con sprints de 2 semanas y revisión cruzada de código antes de cada entrega.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid--3">
      <?php foreach ($servicios as $i => $s): ?>
        <div class="card service-card reveal" id="<?= htmlspecialchars($s['slug'] ?? (string) $s['id']) ?>">
          <div class="num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></div>
          <span class="tag"><?= htmlspecialchars($s['categoria']) ?></span>
          <h3><?= htmlspecialchars($s['titulo']) ?></h3>
          <p><?= htmlspecialchars($s['resumen']) ?></p>
          <ul>
            <?php foreach ($s['incluye'] as $item): ?>
              <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section bg-surface">
  <div class="container" style="text-align:center;">
    <span class="eyebrow" style="justify-content:center;">¿No sabes cuál necesitas?</span>
    <h2 style="max-width:30ch;margin:0 auto 18px;">Describe tu proyecto y te recomendamos el servicio adecuado.</h2>
    <a href="contacto.php" class="btn btn--primary">Solicitar una cotización</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
