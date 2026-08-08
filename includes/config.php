<?php
// includes/config.php — configuración global del sitio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'Soft MYE');
define('SITE_SLOGAN', 'Solución tecnológica en tus manos');
define('BASE_PATH', '');

$nav_items = [
    'index.php'      => 'Inicio',
    'servicios.php'  => 'Servicios',
    'proyectos.php'  => 'Proyectos',
    'contacto.php'   => 'Contacto',
];

function current_page() {
    return basename($_SERVER['PHP_SELF']);
}
