<?php
require_once __DIR__ . '/includes/auth.php';

function slugify(string $texto): string {
    $texto = trim($texto);
    // Transliterar acentos comunes en español
    $texto = strtr($texto, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ñ'=>'n']);
    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-') ?: uniqid('item-');
}

$id       = (int) ($_POST['id'] ?? 0);
$titulo   = trim($_POST['titulo'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$resumen  = trim($_POST['resumen'] ?? '');
$incluye  = trim($_POST['incluye'] ?? '');
$orden    = (int) ($_POST['orden'] ?? 0);
$activo   = isset($_POST['activo']) && $_POST['activo'] === '1' ? 1 : 0;

if ($titulo === '' || $categoria === '' || $resumen === '') {
    header('Location: servicios.php' . ($id ? "?editar=$id" : ''));
    exit;
}

$pdo = get_pdo();

if ($id > 0) {
    $stmt = $pdo->prepare(
        'UPDATE servicios SET titulo=:titulo, categoria=:categoria, resumen=:resumen, incluye=:incluye, orden=:orden, activo=:activo WHERE id=:id'
    );
    $stmt->execute([
        ':titulo' => $titulo, ':categoria' => $categoria, ':resumen' => $resumen,
        ':incluye' => $incluye, ':orden' => $orden, ':activo' => $activo, ':id' => $id,
    ]);
} else {
    $slug = slugify($titulo);
    // Evitar slugs duplicados
    $check = $pdo->prepare('SELECT COUNT(*) FROM servicios WHERE slug = :slug');
    $check->execute([':slug' => $slug]);
    if ($check->fetchColumn() > 0) {
        $slug .= '-' . substr(uniqid(), -4);
    }
    $stmt = $pdo->prepare(
        'INSERT INTO servicios (slug, titulo, categoria, resumen, incluye, orden, activo) VALUES (:slug, :titulo, :categoria, :resumen, :incluye, :orden, :activo)'
    );
    $stmt->execute([
        ':slug' => $slug, ':titulo' => $titulo, ':categoria' => $categoria,
        ':resumen' => $resumen, ':incluye' => $incluye, ':orden' => $orden, ':activo' => $activo,
    ]);
}

header('Location: servicios.php');
exit;
