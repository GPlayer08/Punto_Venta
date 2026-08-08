<?php
require 'config.php';

$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($nombre === '' || $apellido === '' || $email === '' || $telefono === '' || $password === '') {
        $errores[] = 'Todos los campos son obligatorios.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no es válido.';
    }
    if ($password !== $password2) {
        $errores[] = 'Las contraseñas no coinciden.';
    }
    if (strlen($password) < 6) {
        $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errores[] = 'Ya existe una cuenta registrada con ese correo.';
        }
    }

    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nombre, apellido, email, telefono, password_hash) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nombre, $apellido, $email, $telefono, $hash]);
        $exito = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
    <nav>
        <a href="registro.php">Registro</a>
        <a href="login.php">Iniciar sesión</a>
        <a href="habitaciones.php">Ver habitaciones</a>
    </nav>
    <div class="tarjeta">
        <h1>Crear cuenta</h1>

        <?php foreach ($errores as $error): ?>
            <div class="mensaje-error"><?= htmlspecialchars($error) ?></div>
        <?php endforeach; ?>

        <?php if ($exito): ?>
            <div class="mensaje-exito">
                Cuenta creada correctamente. Ya puedes <a href="login.php">iniciar sesión</a>.
            </div>
        <?php else: ?>
        <form method="POST" action="registro.php">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" required>

            <label for="apellido">Apellido</label>
            <input type="text" id="apellido" name="apellido" value="<?= htmlspecialchars($_POST['apellido'] ?? '') ?>" required>

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($_POST['telefono'] ?? '') ?>" required>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>

            <label for="password2">Confirmar contraseña</label>
            <input type="password" id="password2" name="password2" required>

            <button type="submit">Registrarme</button>
        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
