-- =========================================================
-- Soft MYE — Base de datos
-- Importar este archivo desde phpMyAdmin (Laragon):
--   1. Abre phpMyAdmin (icono de Laragon → Database → phpMyAdmin)
--   2. Pestaña "Importar" → selecciona este archivo → "Continuar"
--   El script crea la base de datos, las tablas y datos de ejemplo.
-- =========================================================

CREATE DATABASE IF NOT EXISTS softmye_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE softmye_db;

-- ---------------------------------------------------------
-- Administradores del dashboard
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS administradores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','editor') NOT NULL DEFAULT 'admin',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Usuario administrador de arranque
-- Correo:    admin@softmye.com
-- Contraseña: softmye2026   (cámbiala apenas entres)
INSERT INTO administradores (nombre, correo, password, rol) VALUES
('Administrador Soft MYE', 'admin@softmye.com', '$2y$10$YWm48MBR/dOp.k6CkDLLb.6Z9cK5liJcRegw5FTPfIMX0IxtXtB2y', 'admin');

-- ---------------------------------------------------------
-- Solicitudes de contacto (leads del formulario web)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS solicitudes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(30) DEFAULT NULL,
  servicio VARCHAR(100) NOT NULL,
  presupuesto VARCHAR(50) DEFAULT NULL,
  mensaje TEXT NOT NULL,
  estado ENUM('nuevo','en_proceso','contactado','cerrado') NOT NULL DEFAULT 'nuevo',
  ip VARCHAR(45) DEFAULT NULL,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Catálogo de servicios (editable desde el dashboard)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS servicios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  categoria VARCHAR(50) NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  resumen TEXT NOT NULL,
  incluye TEXT NOT NULL COMMENT 'un punto por línea',
  orden INT NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO servicios (slug, categoria, titulo, resumen, incluye, orden) VALUES
('paginas-web', 'B2C', 'Páginas web', 'Sitios y portafolios para personas físicas y emprendedores que necesitan presencia digital sin complicaciones.', 'Diseño a medida\nOptimización para móviles\nHasta 5 secciones', 1),
('apps-moviles', 'B2C', 'Aplicaciones móviles', 'Apps nativas o híbridas para llevar tu servicio o producto directo al teléfono de tus clientes.', 'iOS y Android\nNotificaciones push\nPublicación en tiendas', 2),
('sistemas-medida', 'B2B', 'Sistemas y software a medida', 'Sistemas web y de escritorio diseñados sobre los procesos reales de tu empresa, no al revés.', 'Levantamiento de requerimientos\nSprints de 2 semanas\nEntregas incrementales', 3),
('ecommerce', 'B2B', 'E-commerce corporativo', 'Tiendas en línea con pasarela de pagos, inventario y panel administrativo propio.', 'Pasarela de pago\nPanel de administración\nControl de inventario', 4),
('plataformas-institucionales', 'B2G', 'Plataformas institucionales', 'Sistemas para instituciones educativas, gubernamentales o de salud, con foco en accesibilidad y normativa.', 'Accesibilidad web\nRoles y permisos\nCumplimiento normativo', 5),
('mantenimiento-soporte', 'Soporte', 'Mantenimiento y soporte', 'Seguimiento post-entrega gestionado en tablero Kanban, con tiempo de respuesta garantizado.', 'Respuesta en 24h hábiles\nHosting propio disponible\nTablero de tickets', 6),
('consultoria', 'Consultoría', 'Consultoría en transformación digital', 'Diagnóstico de procesos actuales y hoja de ruta para digitalizar tu operación.', 'Diagnóstico de procesos\nPlan de digitalización\nAcompañamiento continuo', 7);

-- ---------------------------------------------------------
-- Catálogo de proyectos / portafolio (editable desde el dashboard)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS proyectos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  nombre VARCHAR(150) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  resumen TEXT NOT NULL,
  stack VARCHAR(255) NOT NULL COMMENT 'tecnologías separadas por coma',
  anio INT NOT NULL,
  orden INT NOT NULL DEFAULT 0,
  activo TINYINT(1) NOT NULL DEFAULT 1,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO proyectos (slug, nombre, categoria, resumen, stack, anio, orden) VALUES
('colegio-san-rafael', 'Portal institucional — Colegio San Rafael', 'B2G', 'Sitio informativo y panel de admisiones para una institución educativa, con formularios accesibles y gestor de noticias.', 'PHP,MySQL,Bootstrap', 2025, 1),
('sabor-criollo', 'App de pedidos — Sabor Criollo', 'B2C', 'Aplicación móvil de pedidos y delivery con seguimiento en tiempo real y notificaciones push.', 'React Native,Node.js,Firebase', 2025, 2),
('ferreteria-central', 'Sistema de inventario — Ferretería Central', 'B2B', 'Sistema web a medida para control de inventario, facturación y reportes de ventas multi-sucursal.', 'Laravel,MySQL,Vue.js', 2024, 3),
('boutique-luna', 'Tienda en línea — Boutique Luna', 'B2C', 'E-commerce completo con pasarela de pago local, catálogo dinámico y panel de administración.', 'PHP,JavaScript,MySQL', 2024, 4),
('ayuntamiento-municipal', 'Plataforma de trámites — Ayuntamiento Municipal', 'B2G', 'Plataforma para solicitud y seguimiento de trámites ciudadanos, con roles diferenciados por dependencia.', 'PHP,PostgreSQL,JavaScript', 2023, 5),
('grupo-consultores-xyz', 'CRM interno — Grupo Consultores XYZ', 'B2B', 'CRM a medida para dar seguimiento a clientes, cotizaciones y proyectos desde el primer contacto.', 'Laravel,MySQL,Chart.js', 2023, 6);
