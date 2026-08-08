<?php
require_once __DIR__ . '/includes/auth.php';

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = get_pdo()->prepare('DELETE FROM proyectos WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: proyectos.php');
exit;
