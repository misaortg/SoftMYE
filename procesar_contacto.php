<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// Solo aceptar envíos por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contacto.php');
    exit;
}

// --- 1. Recolectar y limpiar datos ---
$nombre      = trim($_POST['nombre'] ?? '');
$correo      = trim($_POST['correo'] ?? '');
$telefono    = trim($_POST['telefono'] ?? '');
$servicio    = trim($_POST['servicio'] ?? '');
$presupuesto = trim($_POST['presupuesto'] ?? '');
$mensaje     = trim($_POST['mensaje'] ?? '');

$old = compact('nombre', 'correo', 'telefono', 'servicio', 'presupuesto', 'mensaje');
$errores = [];

// --- 2. Validar ---
if ($nombre === '' || strlen($nombre) < 3) {
    $errores['nombre'] = 'Ingresa tu nombre completo (mínimo 3 caracteres).';
}

if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores['correo'] = 'Ingresa un correo electrónico válido.';
}

if ($telefono !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $telefono)) {
    $errores['telefono'] = 'Ese teléfono no parece válido.';
}

$servicios_validos = ['Página web', 'Aplicación móvil', 'Sistema a medida', 'E-commerce', 'Plataforma institucional', 'Mantenimiento y soporte', 'Consultoría', 'Otro'];
if (!in_array($servicio, $servicios_validos, true)) {
    $errores['servicio'] = 'Selecciona un servicio de la lista.';
}

if (strlen($mensaje) < 20) {
    $errores['mensaje'] = 'Cuéntanos un poco más sobre tu proyecto (mínimo 20 caracteres).';
} elseif (strlen($mensaje) > 600) {
    $errores['mensaje'] = 'El mensaje es muy largo (máximo 600 caracteres).';
}

// --- 3. Si hay errores, volver al formulario con los datos ya escritos ---
if (!empty($errores)) {
    $_SESSION['contacto_errores'] = $errores;
    $_SESSION['contacto_old'] = $old;
    header('Location: contacto.php#contactForm');
    exit;
}

// --- 4. Guardar la solicitud en la base de datos ---
try {
    $pdo = get_pdo();
    $stmt = $pdo->prepare(
        'INSERT INTO solicitudes (nombre, correo, telefono, servicio, presupuesto, mensaje, ip)
         VALUES (:nombre, :correo, :telefono, :servicio, :presupuesto, :mensaje, :ip)'
    );
    $stmt->execute([
        ':nombre'      => $nombre,
        ':correo'      => $correo,
        ':telefono'    => $telefono ?: null,
        ':servicio'    => $servicio,
        ':presupuesto' => $presupuesto ?: null,
        ':mensaje'     => $mensaje,
        ':ip'          => $_SERVER['REMOTE_ADDR'] ?? null,
    ]);
} catch (PDOException $e) {
    // No exponemos el detalle del error al usuario; lo mandamos de vuelta con un aviso genérico.
    $_SESSION['contacto_errores'] = ['general' => 'No pudimos guardar tu solicitud. Intenta de nuevo en unos minutos.'];
    $_SESSION['contacto_old'] = $old;
    header('Location: contacto.php#contactForm');
    exit;
}

// En un entorno real, aquí también se podría enviar un correo de aviso al equipo de ventas, ej:
// mail('ventas@softmye.com', 'Nueva solicitud: ' . $servicio, $mensaje);

// --- 5. Redirigir con mensaje de éxito (patrón Post/Redirect/Get) ---
$_SESSION['contacto_exito'] = true;
header('Location: contacto.php#contactForm');
exit;
