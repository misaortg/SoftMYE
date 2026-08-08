<?php
require_once __DIR__ . '/includes/auth.php';
$admin_title = 'Resumen';

$pdo = get_pdo();

$total       = (int) $pdo->query("SELECT COUNT(*) FROM solicitudes")->fetchColumn();
$nuevos      = (int) $pdo->query("SELECT COUNT(*) FROM solicitudes WHERE estado = 'nuevo'")->fetchColumn();
$en_proceso  = (int) $pdo->query("SELECT COUNT(*) FROM solicitudes WHERE estado = 'en_proceso'")->fetchColumn();
$cerrados    = (int) $pdo->query("SELECT COUNT(*) FROM solicitudes WHERE estado = 'cerrado'")->fetchColumn();

$por_servicio = $pdo->query(
    "SELECT servicio, COUNT(*) AS total FROM solicitudes GROUP BY servicio ORDER BY total DESC"
)->fetchAll();
$max_servicio = $por_servicio ? max(array_column($por_servicio, 'total')) : 1;

$recientes = $pdo->query(
    "SELECT * FROM solicitudes ORDER BY creado_en DESC LIMIT 6"
)->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="stat-grid">
  <div class="stat-card accent"><div class="stat-label">Solicitudes totales</div><div class="stat-num"><?= $total ?></div></div>
  <div class="stat-card"><div class="stat-label">Nuevas</div><div class="stat-num"><?= $nuevos ?></div></div>
  <div class="stat-card"><div class="stat-label">En proceso</div><div class="stat-num"><?= $en_proceso ?></div></div>
  <div class="stat-card"><div class="stat-label">Cerradas</div><div class="stat-num"><?= $cerrados ?></div></div>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Solicitudes por servicio</h2>
  </div>
  <?php if (!$por_servicio): ?>
    <p class="empty-note">Todavía no hay solicitudes registradas.</p>
  <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:14px;">
      <?php foreach ($por_servicio as $row): ?>
        <div>
          <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:6px;">
            <span><?= htmlspecialchars($row['servicio']) ?></span>
            <span class="cell-muted"><?= $row['total'] ?></span>
          </div>
          <div style="background:var(--bg);border-radius:100px;height:8px;overflow:hidden;">
            <div style="width:<?= round(($row['total'] / $max_servicio) * 100) ?>%;background:var(--red);height:100%;"></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Solicitudes recientes</h2>
    <a href="solicitudes.php" class="btn btn--ghost btn--sm">Ver todas</a>
  </div>
  <?php if (!$recientes): ?>
    <p class="empty-note">Todavía no hay solicitudes registradas. Aparecerán aquí en cuanto alguien use el formulario de contacto del sitio.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr><th>Fecha</th><th>Nombre</th><th>Servicio</th><th>Estado</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recientes as $r): ?>
            <tr>
              <td class="cell-muted"><?= date('d/m/Y H:i', strtotime($r['creado_en'])) ?></td>
              <td><?= htmlspecialchars($r['nombre']) ?><br><span class="cell-muted"><?= htmlspecialchars($r['correo']) ?></span></td>
              <td><?= htmlspecialchars($r['servicio']) ?></td>
              <td><span class="pill pill--<?= $r['estado'] ?>"><?= ucfirst(str_replace('_', ' ', $r['estado'])) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
