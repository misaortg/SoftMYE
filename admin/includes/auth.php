<?php
// admin/includes/auth.php — protege las páginas del dashboard
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

/** Devuelve los datos del admin en sesión, usados en la barra superior. */
function admin_actual(): array {
    return [
        'id'     => $_SESSION['admin_id'],
        'nombre' => $_SESSION['admin_nombre'] ?? 'Administrador',
        'rol'    => $_SESSION['admin_rol'] ?? 'admin',
    ];
}
