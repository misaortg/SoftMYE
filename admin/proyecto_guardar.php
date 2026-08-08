<?php
require_once __DIR__ . '/includes/auth.php';

function slugify_proyecto(string $texto): string {
    $texto = trim($texto);
    $texto = strtr($texto, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ñ'=>'n']);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-') ?: uniqid('proyecto-');
}

$id        = (int) ($_POST['id'] ?? 0);
$nombre    = trim($_POST['nombre'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$resumen   = trim($_POST['resumen'] ?? '');
$stack     = trim($_POST['stack'] ?? '');
$anio      = (int) ($_POST['anio'] ?? date('Y'));
$orden     = (int) ($_POST['orden'] ?? 0);
$activo    = isset($_POST['activo']) && $_POST['activo'] === '1' ? 1 : 0;

if ($nombre === '' || $categoria === '' || $resumen === '') {
    header('Location: proyectos.php' . ($id ? "?editar=$id" : ''));
    exit;
}

$pdo = get_pdo();

if ($id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE proyectos SET nombre=:nombre, categoria=:categoria, resumen=:resumen, stack=:stack, anio=:anio, orden=:orden, activo=:activo WHERE id=:id'
    );
    $stmt->execute([
        ':nombre' => $nombre, ':categoria' => $categoria, ':resumen' => $resumen,
        ':stack' => $stack, ':anio' => $anio, ':orden' => $orden, ':activo' => $activo, ':id' => $id,
    ]);
} else {
    $slug = slugify_proyecto($nombre);
    $check = $pdo->prepare('SELECT COUNT(*) FROM proyectos WHERE slug = :slug');
    $check->execute([':slug' => $slug]);
    if ($check->fetchColumn() > 0) {
        $slug .= '-' . substr(uniqid(), -4);
    }
    $stmt = $pdo->prepare(
        'INSERT INTO proyectos (slug, nombre, categoria, resumen, stack, anio, orden, activo) VALUES (:slug, :nombre, :categoria, :resumen, :stack, :anio, :orden, :activo)'
    );
    $stmt->execute([
        ':slug' => $slug, ':nombre' => $nombre, ':categoria' => $categoria, ':resumen' => $resumen,
        ':stack' => $stack, ':anio' => $anio, ':orden' => $orden, ':activo' => $activo,
    ]);
}

header('Location: proyectos.php');
exit;
