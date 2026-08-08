<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

// Si ya hay sesión activa, ir directo al dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($correo === '' || $password === '') {
        $error = 'Ingresa tu correo y contraseña.';
    } else {
        try {
            $pdo = get_pdo();
            $stmt = $pdo->prepare('SELECT * FROM administradores WHERE correo = :correo LIMIT 1');
            $stmt->execute([':correo' => $correo]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id']     = $admin['id'];
                $_SESSION['admin_nombre'] = $admin['nombre'];
                $_SESSION['admin_rol']    = $admin['rol'];
                header('Location: index.php');
                exit;
            }
            $error = 'Correo o contraseña incorrectos.';
        } catch (PDOException $e) {
            $error = 'No se pudo conectar a la base de datos. Verifica que MySQL esté corriendo en Laragon.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar sesión — Panel Soft MYE</title>
<meta name="robots" content="noindex, nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div class="login-shell">
  <div class="login-card">
    <div class="admin-brand">
        <a href="index.php" class="brand">
      <img src="assets/img/myelogo.png" alt="Soft MYE" class="brand-logo">
</a>
    </div>
    <p class="login-sub">Inicia sesión para gestionar solicitudes, servicios y proyectos.</p>

    <?php if ($error): ?>
      <div class="alert alert--error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="field">
        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>" required autofocus>
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>
      </div>
      <button type="submit" class="btn btn--primary btn--block">Entrar</button>
    </form>
  </div>
</div>
</body>
</html>
