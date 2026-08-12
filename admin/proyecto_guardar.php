<?php

require_once __DIR__ . '/includes/auth.php';


function slugify_proyecto(string $texto): string
{
    $texto = trim($texto);

    $texto = strtr($texto, [
        'á' => 'a',
        'é' => 'e',
        'í' => 'i',
        'ó' => 'o',
        'ú' => 'u',
        'ñ' => 'n',
        'Á' => 'a',
        'É' => 'e',
        'Í' => 'i',
        'Ó' => 'o',
        'Ú' => 'u',
        'Ñ' => 'n'
    ]);

    $texto = strtolower($texto);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);

    return trim($texto, '-') ?: uniqid('proyecto-');
}


/*
|--------------------------------------------------------------------------
| Datos del formulario
|--------------------------------------------------------------------------
*/

$id        = (int) ($_POST['id'] ?? 0);
$nombre    = trim($_POST['nombre'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$resumen   = trim($_POST['resumen'] ?? '');
$stack     = trim($_POST['stack'] ?? '');
$anio      = (int) ($_POST['anio'] ?? date('Y'));
$orden     = (int) ($_POST['orden'] ?? 0);
$activo    = isset($_POST['activo']) && $_POST['activo'] === '1' ? 1 : 0;


/*
|--------------------------------------------------------------------------
| Validaciones básicas
|--------------------------------------------------------------------------
*/

if ($nombre === '' || $categoria === '' || $resumen === '') {
    header('Location: proyectos.php' . ($id ? "?editar=$id" : ''));
    exit;
}


$pdo = get_pdo();


/*
|--------------------------------------------------------------------------
| Configuración de imágenes
|--------------------------------------------------------------------------
*/

$directorioRelativo = '../uploads/proyectos/';
$directorioFisico = __DIR__ . '/../uploads/proyectos/';

$imagenNueva = null;


/*
|--------------------------------------------------------------------------
| Procesar imagen
|--------------------------------------------------------------------------
*/

if (
    isset($_FILES['imagen']) &&
    $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE
) {

    if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        die('Error al subir la imagen.');
    }

    // Máximo 5 MB
    if ($_FILES['imagen']['size'] > 5 * 1024 * 1024) {
        die('La imagen no puede superar los 5 MB.');
    }

    /*
     * Validar que realmente sea una imagen
     */
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['imagen']['tmp_name']);

    $tiposPermitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($tiposPermitidos[$mime])) {
        die('Formato de imagen no permitido. Utiliza JPG, PNG o WEBP.');
    }

    /*
     * Crear carpeta si no existe
     */
    if (!is_dir($directorioFisico)) {
        mkdir($directorioFisico, 0755, true);
    }

    /*
     * Nombre único para evitar conflictos
     */
    $extension = $tiposPermitidos[$mime];

    $nombreArchivo = 'proyecto-' .
        ($id > 0 ? $id : uniqid()) .
        '-' .
        bin2hex(random_bytes(4)) .
        '.' .
        $extension;

    $rutaFisica = $directorioFisico . $nombreArchivo;
    $rutaBD = 'uploads/proyectos/' . $nombreArchivo;

    /*
     * Mover archivo
     */
    if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaFisica)) {
        die('No fue posible guardar la imagen.');
    }

    $imagenNueva = $rutaBD;
}


/*
|--------------------------------------------------------------------------
| EDITAR PROYECTO
|--------------------------------------------------------------------------
*/

if ($id > 0) {

    // Obtener proyecto actual
    $stmtActual = $pdo->prepare(
        'SELECT imagen FROM proyectos WHERE id = :id'
    );

    $stmtActual->execute([
        ':id' => $id
    ]);

    $proyectoActual = $stmtActual->fetch();


    if (!$proyectoActual) {
        header('Location: proyectos.php');
        exit;
    }


    /*
     * Si se subió una imagen nueva,
     * reemplazamos la anterior.
     */
    if ($imagenNueva !== null) {

        $stmt = $pdo->prepare(
            'UPDATE proyectos
             SET nombre = :nombre,
                 categoria = :categoria,
                 resumen = :resumen,
                 stack = :stack,
                 imagen = :imagen,
                 anio = :anio,
                 orden = :orden,
                 activo = :activo
             WHERE id = :id'
        );

        $stmt->execute([
            ':nombre'    => $nombre,
            ':categoria' => $categoria,
            ':resumen'   => $resumen,
            ':stack'     => $stack,
            ':imagen'    => $imagenNueva,
            ':anio'      => $anio,
            ':orden'     => $orden,
            ':activo'    => $activo,
            ':id'        => $id
        ]);


        /*
         * Eliminar imagen anterior del servidor
         */
        if (!empty($proyectoActual['imagen'])) {

            $imagenAnterior = __DIR__ . '/../' . $proyectoActual['imagen'];

            if (
                file_exists($imagenAnterior) &&
                is_file($imagenAnterior)
            ) {
                unlink($imagenAnterior);
            }
        }

    } else {

        /*
         * No se seleccionó nueva imagen.
         * Se conserva la actual.
         */
        $stmt = $pdo->prepare(
            'UPDATE proyectos
             SET nombre = :nombre,
                 categoria = :categoria,
                 resumen = :resumen,
                 stack = :stack,
                 anio = :anio,
                 orden = :orden,
                 activo = :activo
             WHERE id = :id'
        );

        $stmt->execute([
            ':nombre'    => $nombre,
            ':categoria' => $categoria,
            ':resumen'   => $resumen,
            ':stack'     => $stack,
            ':anio'      => $anio,
            ':orden'     => $orden,
            ':activo'    => $activo,
            ':id'        => $id
        ]);
    }


/*
|--------------------------------------------------------------------------
| NUEVO PROYECTO
|--------------------------------------------------------------------------
*/

} else {

    $slug = slugify_proyecto($nombre);


    /*
     * Verificar slug
     */
    $check = $pdo->prepare(
        'SELECT COUNT(*) FROM proyectos WHERE slug = :slug'
    );

    $check->execute([
        ':slug' => $slug
    ]);


    if ($check->fetchColumn() > 0) {
        $slug .= '-' . substr(uniqid(), -4);
    }


    /*
     * Insertar proyecto
     */
    $stmt = $pdo->prepare(
        'INSERT INTO proyectos
        (
            slug,
            nombre,
            categoria,
            resumen,
            stack,
            imagen,
            anio,
            orden,
            activo
        )
        VALUES
        (
            :slug,
            :nombre,
            :categoria,
            :resumen,
            :stack,
            :imagen,
            :anio,
            :orden,
            :activo
        )'
    );


    $stmt->execute([
        ':slug'      => $slug,
        ':nombre'    => $nombre,
        ':categoria' => $categoria,
        ':resumen'   => $resumen,
        ':stack'     => $stack,
        ':imagen'    => $imagenNueva,
        ':anio'      => $anio,
        ':orden'     => $orden,
        ':activo'    => $activo
    ]);
}


header('Location: proyectos.php');
exit;