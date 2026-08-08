<?php
$page_title = 'Contacto';
$page_description = 'Cuéntanos sobre tu proyecto y Soft MYE te contacta con una propuesta técnica.';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';

// Recupera mensajes flash y datos previos guardados por procesar_contacto.php
$exito  = $_SESSION['contacto_exito']  ?? null;
$errores = $_SESSION['contacto_errores'] ?? [];
$old    = $_SESSION['contacto_old']    ?? [];
unset($_SESSION['contacto_exito'], $_SESSION['contacto_errores'], $_SESSION['contacto_old']);

function old($campo, $old) {
    return htmlspecialchars($old[$campo] ?? '');
}
function field_class($campo, $errores) {
    return 'field' . (isset($errores[$campo]) ? ' has-error' : '');
}
?>

<section class="page-hero bg-surface">
  <div class="container">
    <span class="eyebrow">Hablemos de tu proyecto</span>
    <h1>Cuéntanos qué necesitas, nosotros nos encargamos del resto.</h1>
    <p>Completa el formulario con el mayor detalle posible. Nuestro equipo comercial revisa cada solicitud y responde en un máximo de 24 horas hábiles.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">

    <div>
      <div class="contact-info-item">
        <div class="ico">✉</div>
        <div><strong>Correo</strong><p>contacto@softmye.com</p></div>
      </div>
      <div class="contact-info-item">
        <div class="ico">☎</div>
        <div><strong>Teléfono</strong><p>+1 (809) 123-4567</p></div>
      </div>
      <div class="contact-info-item">
        <div class="ico">📍</div>
        <div><strong>Oficina</strong><p>La Vega, República Dominicana</p></div>
      </div>
      <div class="contact-info-item">
        <div class="ico">⏱</div>
        <div><strong>Tiempo de respuesta</strong><p>Hasta 24 horas hábiles, según nuestra política de atención a clientes</p></div>
      </div>
    </div>

    <div class="form-card">
      <?php if ($exito): ?>
        <div class="alert alert--success">✓ ¡Gracias! Recibimos tu solicitud y te contactaremos en menos de 24 horas hábiles.</div>
      <?php elseif (!empty($errores)): ?>
        <div class="alert alert--error">Revisa los campos marcados: falta información o el formato no es válido.</div>
      <?php endif; ?>

      <form action="procesar_contacto.php" method="POST" id="contactForm" novalidate>
        <div class="form-row">
          <div class="<?= field_class('nombre', $errores) ?>">
            <label for="nombre">Nombre completo <span class="required">*</span></label>
            <input type="text" id="nombre" name="nombre" value="<?= old('nombre', $old) ?>" placeholder="Ej. Ana Pérez" required>
            <span class="error-msg"><?= htmlspecialchars($errores['nombre'] ?? 'Ingresa tu nombre.') ?></span>
          </div>
          <div class="<?= field_class('correo', $errores) ?>">
            <label for="correo">Correo electrónico <span class="required">*</span></label>
            <input type="email" id="correo" name="correo" value="<?= old('correo', $old) ?>" placeholder="ana@correo.com" required>
            <span class="error-msg"><?= htmlspecialchars($errores['correo'] ?? 'Ingresa un correo válido.') ?></span>
          </div>
        </div>

        <div class="form-row">
          <div class="<?= field_class('telefono', $errores) ?>">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono" value="<?= old('telefono', $old) ?>" placeholder="809-555-0123">
            <span class="error-msg"><?= htmlspecialchars($errores['telefono'] ?? '') ?></span>
          </div>
          <div class="<?= field_class('servicio', $errores) ?>">
            <label for="servicio">Servicio de interés <span class="required">*</span></label>
            <select id="servicio" name="servicio" required>
              <option value="" disabled <?= empty($old['servicio']) ? 'selected' : '' ?>>Selecciona una opción</option>
              <?php
                $opciones = ['Página web', 'Aplicación móvil', 'Sistema a medida', 'E-commerce', 'Plataforma institucional', 'Mantenimiento y soporte', 'Consultoría', 'Otro'];
                foreach ($opciones as $op):
              ?>
                <option value="<?= htmlspecialchars($op) ?>" <?= (($old['servicio'] ?? '') === $op) ? 'selected' : '' ?>><?= htmlspecialchars($op) ?></option>
              <?php endforeach; ?>
            </select>
            <span class="error-msg"><?= htmlspecialchars($errores['servicio'] ?? 'Selecciona un servicio.') ?></span>
          </div>
        </div>

        <div class="field">
          <label for="presupuesto">Presupuesto estimado</label>
          <select id="presupuesto" name="presupuesto">
            <option value="" <?= empty($old['presupuesto']) ? 'selected' : '' ?>>Prefiero no especificar</option>
            <?php foreach (['Menos de $500', '$500 - $1,500', '$1,500 - $5,000', 'Más de $5,000'] as $rango): ?>
              <option value="<?= htmlspecialchars($rango) ?>" <?= (($old['presupuesto'] ?? '') === $rango) ? 'selected' : '' ?>><?= htmlspecialchars($rango) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="<?= field_class('mensaje', $errores) ?>">
          <label for="mensaje">Cuéntanos sobre tu proyecto <span class="required">*</span></label>
          <textarea id="mensaje" name="mensaje" maxlength="600" placeholder="Ej. Necesito una tienda en línea para vender productos artesanales, con pago con tarjeta y catálogo de al menos 50 productos."><?= old('mensaje', $old) ?></textarea>
          <span class="error-msg"><?= htmlspecialchars($errores['mensaje'] ?? 'Cuéntanos brevemente qué necesitas (mínimo 20 caracteres).') ?></span>
        </div>
        <div class="char-count" id="charCount">0 / 600</div>

        <button type="submit" class="btn btn--primary btn--block" id="submitBtn">Enviar solicitud</button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
