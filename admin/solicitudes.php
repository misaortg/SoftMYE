<?php
require_once __DIR__ . '/includes/auth.php';
$admin_title = 'Solicitudes';

$pdo = get_pdo();

// --- Filtros ---
$f_estado   = $_GET['estado'] ?? '';
$f_servicio = $_GET['servicio'] ?? '';
$f_buscar   = trim($_GET['buscar'] ?? '');

$where = [];
$params = [];

if ($f_estado !== '' && in_array($f_estado, ['nuevo', 'en_proceso', 'contactado', 'cerrado'], true)) {
    $where[] = 'estado = :estado';
    $params[':estado'] = $f_estado;
}
if ($f_servicio !== '') {
    $where[] = 'servicio = :servicio';
    $params[':servicio'] = $f_servicio;
}
if ($f_buscar !== '') {
    $where[] = '(nombre LIKE :buscar OR correo LIKE :buscar)';
    $params[':buscar'] = '%' . $f_buscar . '%';
}

$sql = 'SELECT * FROM solicitudes';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY creado_en DESC LIMIT 200';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$solicitudes = $stmt->fetchAll();

$servicios_lista = $pdo->query('SELECT DISTINCT servicio FROM solicitudes ORDER BY servicio')->fetchAll(PDO::FETCH_COLUMN);

// Para que solicitud_accion.php nos devuelva a esta misma vista con los filtros aplicados
$redir = 'solicitudes.php?' . http_build_query(['estado' => $f_estado, 'servicio' => $f_servicio, 'buscar' => $f_buscar]);

require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2>Filtrar solicitudes</h2>
    <span class="cell-muted"><?= count($solicitudes) ?> resultado(s)</span>
  </div>
  <form method="GET" class="filter-form">
    <select name="estado">
      <option value="">Todos los estados</option>
      <?php foreach (['nuevo' => 'Nuevo', 'en_proceso' => 'En proceso', 'contactado' => 'Contactado', 'cerrado' => 'Cerrado'] as $val => $label): ?>
        <option value="<?= $val ?>" <?= $f_estado === $val ? 'selected' : '' ?>><?= $label ?></option>
      <?php endforeach; ?>
    </select>
    <select name="servicio">
      <option value="">Todos los servicios</option>
      <?php foreach ($servicios_lista as $s): ?>
        <option value="<?= htmlspecialchars($s) ?>" <?= $f_servicio === $s ? 'selected' : '' ?>><?= htmlspecialchars($s) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="text" name="buscar" placeholder="Buscar por nombre o correo" value="<?= htmlspecialchars($f_buscar) ?>">
    <button type="submit" class="btn btn--ghost btn--sm">Filtrar</button>
    <?php if ($f_estado || $f_servicio || $f_buscar): ?>
      <a href="solicitudes.php" class="btn btn--ghost btn--sm">Limpiar</a>
    <?php endif; ?>
  </form>
</div>

<div class="panel">
  <?php if (!$solicitudes): ?>
    <p class="empty-note">No hay solicitudes que coincidan con este filtro.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Fecha</th><th>Cliente</th><th>Servicio</th><th>Presupuesto</th><th>Mensaje</th><th>Estado</th><th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($solicitudes as $s): ?>
            <tr>
              <td class="cell-muted"><?= date('d/m/Y H:i', strtotime($s['creado_en'])) ?></td>
              <td>
                <strong><?= htmlspecialchars($s['nombre']) ?></strong><br>
                <span class="cell-muted"><?= htmlspecialchars($s['correo']) ?></span>
                <?php if ($s['telefono']): ?><br><span class="cell-muted"><?= htmlspecialchars($s['telefono']) ?></span><?php endif; ?>
              </td>
              <td><?= htmlspecialchars($s['servicio']) ?></td>
              <td class="cell-muted"><?= htmlspecialchars($s['presupuesto'] ?: '—') ?></td>
              <td class="cell-msg"><?= nl2br(htmlspecialchars($s['mensaje'])) ?></td>
              <td>
                <form method="POST" action="solicitud_accion.php">
                  <input type="hidden" name="accion" value="estado">
                  <input type="hidden" name="id" value="<?= $s['id'] ?>">
                  <input type="hidden" name="redir" value="<?= htmlspecialchars($redir) ?>">
                  <select name="estado" class="status-select pill pill--<?= $s['estado'] ?>" onchange="this.form.submit()">
                    <?php foreach (['nuevo' => 'Nuevo', 'en_proceso' => 'En proceso', 'contactado' => 'Contactado', 'cerrado' => 'Cerrado'] as $val => $label): ?>
                      <option value="<?= $val ?>" <?= $s['estado'] === $val ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
              <td>
                <form method="POST" action="solicitud_accion.php" onsubmit="return confirm('¿Eliminar esta solicitud? Esta acción no se puede deshacer.');">
                  <input type="hidden" name="accion" value="eliminar">
                  <input type="hidden" name="id" value="<?= $s['id'] ?>">
                  <input type="hidden" name="redir" value="<?= htmlspecialchars($redir) ?>">
                  <button type="submit" class="icon-btn icon-btn--danger">Eliminar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
