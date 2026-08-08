<?php
// includes/data.php — catálogo de servicios y proyectos (datos de la empresa)

$servicios = [
    [
        'id' => 'paginas-web',
        'categoria' => 'B2C',
        'titulo' => 'Páginas web',
        'resumen' => 'Sitios y portafolios para personas físicas y emprendedores que necesitan presencia digital sin complicaciones.',
        'incluye' => ['Diseño a medida', 'Optimización para móviles', 'Hasta 5 secciones'],
    ],
    [
        'id' => 'apps-moviles',
        'categoria' => 'B2C',
        'titulo' => 'Aplicaciones móviles',
        'resumen' => 'Apps nativas o híbridas para llevar tu servicio o producto directo al teléfono de tus clientes.',
        'incluye' => ['iOS y Android', 'Notificaciones push', 'Publicación en tiendas'],
    ],
    [
        'id' => 'sistemas-medida',
        'categoria' => 'B2B',
        'titulo' => 'Sistemas y software a medida',
        'resumen' => 'Sistemas web y de escritorio diseñados sobre los procesos reales de tu empresa, no al revés.',
        'incluye' => ['Levantamiento de requerimientos', 'Sprints de 2 semanas', 'Entregas incrementales'],
    ],
    [
        'id' => 'ecommerce',
        'categoria' => 'B2B',
        'titulo' => 'E-commerce corporativo',
        'resumen' => 'Tiendas en línea con pasarela de pagos, inventario y panel administrativo propio.',
        'incluye' => ['Pasarela de pago', 'Panel de administración', 'Control de inventario'],
    ],
    [
        'id' => 'plataformas-institucionales',
        'categoria' => 'B2G',
        'titulo' => 'Plataformas institucionales',
        'resumen' => 'Sistemas para instituciones educativas, gubernamentales o de salud, con foco en accesibilidad y normativa.',
        'incluye' => ['Accesibilidad web', 'Roles y permisos', 'Cumplimiento normativo'],
    ],
    [
        'id' => 'mantenimiento-soporte',
        'categoria' => 'Soporte',
        'titulo' => 'Mantenimiento y soporte',
        'resumen' => 'Seguimiento post-entrega gestionado en tablero Kanban, con tiempo de respuesta garantizado.',
        'incluye' => ['Respuesta en 24h hábiles', 'Hosting propio disponible', 'Tablero de tickets'],
    ],
    [
        'id' => 'consultoria',
        'categoria' => 'Consultoría',
        'titulo' => 'Consultoría en transformación digital',
        'resumen' => 'Diagnóstico de procesos actuales y hoja de ruta para digitalizar tu operación.',
        'incluye' => ['Diagnóstico de procesos', 'Plan de digitalización', 'Acompañamiento continuo'],
    ],
];

$proyectos = [
    [
        'id' => 'colegio-san-rafael',
        'nombre' => 'Portal institucional — Colegio San Rafael',
        'categoria' => 'B2G',
        'resumen' => 'Sitio informativo y panel de admisiones para una institución educativa, con formularios accesibles y gestor de noticias.',
        'stack' => ['PHP', 'MySQL', 'Bootstrap'],
        'anio' => 2025,
    ],
    [
        'id' => 'sabor-criollo',
        'nombre' => 'App de pedidos — Sabor Criollo',
        'categoria' => 'B2C',
        'resumen' => 'Aplicación móvil de pedidos y delivery con seguimiento en tiempo real y notificaciones push.',
        'stack' => ['React Native', 'Node.js', 'Firebase'],
        'anio' => 2025,
    ],
    [
        'id' => 'ferreteria-central',
        'nombre' => 'Sistema de inventario — Ferretería Central',
        'categoria' => 'B2B',
        'resumen' => 'Sistema web a medida para control de inventario, facturación y reportes de ventas multi-sucursal.',
        'stack' => ['Laravel', 'MySQL', 'Vue.js'],
        'anio' => 2024,
    ],
    [
        'id' => 'boutique-luna',
        'nombre' => 'Tienda en línea — Boutique Luna',
        'categoria' => 'B2C',
        'resumen' => 'E-commerce completo con pasarela de pago local, catálogo dinámico y panel de administración.',
        'stack' => ['PHP', 'JavaScript', 'MySQL'],
        'anio' => 2024,
    ],
    [
        'id' => 'ayuntamiento-municipal',
        'nombre' => 'Plataforma de trámites — Ayuntamiento Municipal',
        'categoria' => 'B2G',
        'resumen' => 'Plataforma para solicitud y seguimiento de trámites ciudadanos, con roles diferenciados por dependencia.',
        'stack' => ['PHP', 'PostgreSQL', 'JavaScript'],
        'anio' => 2023,
    ],
    [
        'id' => 'grupo-consultores-xyz',
        'nombre' => 'CRM interno — Grupo Consultores XYZ',
        'categoria' => 'B2B',
        'resumen' => 'CRM a medida para dar seguimiento a clientes, cotizaciones y proyectos desde el primer contacto.',
        'stack' => ['Laravel', 'MySQL', 'Chart.js'],
        'anio' => 2023,
    ],
];
