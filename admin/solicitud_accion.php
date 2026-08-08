<?php
require_once __DIR__ . '/includes/auth.php';

$accion = $_POST['accion'] ?? '';
$id     = (int) ($_POST['id'] ?? 0);
$redir  = $_POST['redir'] ?? 'solicitudes.php';

// Solo permitir redirigir dentro del propio panel (evita open redirect)
if (!preg_match('#^solicitudes\.php(\?.*)?$#', $redir)) {
    $redir = 'solicitudes.php';
}

if ($id > 0) {
    $pdo = get_pdo();

    if ($accion === 'estado') {
        $estado = $_POST['estado'] ?? '';
        if (in_array($estado, ['nuevo', 'en_proceso', 'contactado', 'cerrado'], true)) {
            $stmt = $pdo->prepare('UPDATE solicitudes SET estado = :estado WHERE id = :id');
            $stmt->execute([':estado' => $estado, ':id' => $id]);
        }
    } elseif ($accion === 'eliminar') {
        $stmt = $pdo->prepare('DELETE FROM solicitudes WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}

header('Location: ' . $redir);
exit;
