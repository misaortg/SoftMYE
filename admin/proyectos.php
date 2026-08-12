<?php
require_once __DIR__ . '/includes/auth.php';
$admin_title = 'Proyectos';

$pdo = get_pdo();

$editando = null;
if (!empty($_GET['editar'])) {
    $stmt = $pdo->prepare('SELECT * FROM proyectos WHERE id = :id');
    $stmt->execute([':id' => (int) $_GET['editar']]);
    $editando = $stmt->fetch() ?: null;
}

$proyectos = $pdo->query('SELECT * FROM proyectos ORDER BY orden ASC, id DESC')->fetchAll();

require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= $editando ? 'Editar proyecto' : 'Agregar nuevo proyecto' ?></h2>
    <?php if ($editando): ?><a href="proyectos.php" class="btn btn--ghost btn--sm">Cancelar edición</a><?php endif; ?>
  </div>

  <form method="POST" action="proyecto_guardar.php" class="crud-form" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $editando['id'] ?? '' ?>">
    <div class="field">
      <label>Nombre del proyecto <span class="required">*</span></label>
      <input type="text" name="nombre" required value="<?= htmlspecialchars($editando['nombre'] ?? '') ?>" placeholder="Ej. Tienda en línea — Boutique Luna">
    </div>
    <div class="form-row">
      <div class="field">
        <label>Categoría <span class="required">*</span></label>
        <input type="text" name="categoria" required value="<?= htmlspecialchars($editando['categoria'] ?? '') ?>" placeholder="Ej. B2C, B2B, B2G">
      </div>
      <div class="field">
        <label>Año <span class="required">*</span></label>
        <input type="number" name="anio" required min="2000" max="2100" value="<?= htmlspecialchars($editando['anio'] ?? date('Y')) ?>">
      </div>
    </div>
    <div class="field">
      <label>Resumen <span class="required">*</span></label>
      <textarea name="resumen" required placeholder="Qué se hizo y para quién"><?= htmlspecialchars($editando['resumen'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label>Tecnologías usadas</label>
      <input type="text" name="stack" value="<?= htmlspecialchars($editando['stack'] ?? '') ?>" placeholder="Ej. PHP, MySQL, JavaScript">
      <span class="hint">Sepáralas con comas.</span>
    </div>
    <div class="field">
  <label>Imagen del proyecto</label>

  <?php if (!empty($editando['imagen'])): ?>
    <div style="margin-bottom:12px;">
      <img 
        src="../<?= htmlspecialchars($editando['imagen']) ?>" 
        alt="<?= htmlspecialchars($editando['nombre']) ?>"
        style="width:220px;height:130px;object-fit:cover;border-radius:10px;border:1px solid #ddd;"
      >
    </div>

    <span class="hint" style="display:block;margin-bottom:8px;">
      Imagen actual. Selecciona otra solamente si deseas reemplazarla.
    </span>
  <?php endif; ?>

  <input 
    type="file" 
    name="imagen"
    accept="image/jpeg,image/png,image/webp"
  >

  <span class="hint">
    Formatos permitidos: JPG, PNG o WEBP. Tamaño máximo: 5 MB.
  </span>
</div>
    <div class="form-row">
      <div class="field">
        <label>Orden</label>
        <input type="number" name="orden" value="<?= htmlspecialchars($editando['orden'] ?? count($proyectos) + 1) ?>">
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
      <button type="submit" class="btn btn--primary"><?= $editando ? 'Guardar cambios' : 'Agregar proyecto' ?></button>
    </div>
  </form>
</div>

<div class="panel">
  <div class="panel-head"><h2>Proyectos publicados</h2></div>
  <?php if (!$proyectos): ?>
    <p class="empty-note">Todavía no hay proyectos cargados.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
  <tr>
    <th>Orden</th>
    <th>Imagen</th>
    <th>Proyecto</th>
    <th>Categoría</th>
    <th>Año</th>
    <th>Estado</th>
    <th>Acciones</th>
  </tr>
</thead>
        <tbody>
          <?php foreach ($proyectos as $p): ?>
            <tr>
              <td class="cell-muted"><?= $p['orden'] ?></td>
              <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
              <td><?= htmlspecialchars($p['categoria']) ?></td>
              <td class="cell-muted"><?= $p['anio'] ?></td>
              <td><?= $p['activo'] ? '<span class="pill pill--contactado">Visible</span>' : '<span class="pill pill--cerrado">Oculto</span>' ?></td>
              <td>
                <div class="row-actions">
                  <a href="proyectos.php?editar=<?= $p['id'] ?>" class="icon-btn">Editar</a>
                  <form method="POST" action="proyecto_eliminar.php" onsubmit="return confirm('¿Eliminar el proyecto «<?= htmlspecialchars(addslashes($p['nombre'])) ?>»?');">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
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
