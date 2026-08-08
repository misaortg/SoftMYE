<?php
require_once __DIR__ . '/includes/auth.php';
$admin_title = 'Servicios';

$pdo = get_pdo();

// --- Modo edición: si viene ?editar=ID, se precarga el formulario ---
$editando = null;
if (!empty($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM servicios WHERE id = :id');
    $stmt->execute([':id' => (int) $_GET['editar']]);
    $editando = $stmt->fetch() ?: null;
}

$servicios = $pdo->query('SELECT * FROM servicios ORDER BY orden ASC, id ASC')->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= $editando ? 'Editar servicio' : 'Agregar nuevo servicio' ?></h2>
    <?php if ($editando): ?><a href="servicios.php" class="btn btn--ghost btn--sm">Cancelar edición</a><?php endif; ?>
  </div>

  <form method="POST" action="servicio_guardar.php" class="crud-form">
    <input type="hidden" name="id" value="<?= $editando['id'] ?? '' ?>">
    <div class="form-row">
      <div class="field">
        <label>Título <span class="required">*</span></label>
        <input type="text" name="titulo" required value="<?= htmlspecialchars($editando['titulo'] ?? '') ?>" placeholder="Ej. Páginas web">
      </div>
      <div class="field">
        <label>Categoría <span class="required">*</span></label>
        <input type="text" name="categoria" required value="<?= htmlspecialchars($editando['categoria'] ?? '') ?>" placeholder="Ej. B2C, B2B, B2G, Soporte...">
      </div>
    </div>
    <div class="field">
      <label>Resumen <span class="required">*</span></label>
      <textarea name="resumen" required placeholder="Descripción breve del servicio"><?= htmlspecialchars($editando['resumen'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label>Qué incluye</label>
      <textarea name="incluye" placeholder="Un punto por línea"><?= htmlspecialchars($editando['incluye'] ?? '') ?></textarea>
      <span class="hint">Escribe cada punto en una línea distinta; así se listan en la página pública.</span>
    </div>
    <div class="form-row">
      <div class="field">
        <label>Orden</label>
        <input type="number" name="orden" value="<?= htmlspecialchars($editando['orden'] ?? count($servicios) + 1) ?>">
      </div>
      <div class="field">
        <label>Estado</label>
        <select name="activo">
          <option value="1" <?= (!$editando || $editando['activo']) ? 'selected' : '' ?>>Visible en el sitio</option>
          <option value="0" <?= ($editando && !$editando['activo']) ? 'selected' : '' ?>>Oculto</option>
        </select>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn--primary"><?= $editando ? 'Guardar cambios' : 'Agregar servicio' ?></button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Servicios publicados</h2></div>
  <?php if (!$servicios): ?>
    <p class="empty-note">Todavía no hay servicios cargados.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Orden</th><th>Título</th><th>Categoría</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
          <?php foreach ($servicios as $s): ?>
            <tr>
              <td class="cell-muted"><?= $s['orden'] ?></td>
              <td><strong><?= htmlspecialchars($s['titulo']) ?></strong><br><span class="cell-muted"><?= htmlspecialchars(mb_strimwidth($s['resumen'], 0, 70, '…')) ?></span></td>
              <td><?= htmlspecialchars($s['categoria']) ?></td>
              <td><?= $s['activo'] ? '<span class="pill pill--contactado">Visible</span>' : '<span class="pill pill--cerrado">Oculto</span>' ?></td>
              <td>
                <div class="row-actions">
                  <a href="servicios.php?editar=<?= $s['id'] ?>" class="icon-btn">Editar</a>
                  <form method="POST" action="servicio_eliminar.php" onsubmit="return confirm('¿Eliminar el servicio «<?= htmlspecialchars(addslashes($s['titulo'])) ?>»?');">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button type="submit" class="icon-btn icon-btn--danger">Eliminar</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>
