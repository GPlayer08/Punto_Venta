<?php
require 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: habitaciones.php');
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$habitacion_id = $_POST['habitacion_id'] ?? null;
$fecha_entrada = $_POST['fecha_entrada'] ?? null;

if (!$habitacion_id || !$fecha_entrada) {
    header('Location: habitaciones.php');
    exit;
}

// Verifica que la habitación siga disponible (evita doble reserva)
$stmt = $pdo->prepare("SELECT estado FROM habitaciones WHERE id = ?");
$stmt->execute([$habitacion_id]);
$habitacion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$habitacion || $habitacion['estado'] !== 'disponible') {
    header('Location: habitaciones.php?error=no_disponible');
    exit;
}

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare(
        "INSERT INTO reservaciones (usuario_id, habitacion_id, fecha_entrada) VALUES (?, ?, ?)"
    );
    $stmt->execute([$usuario_id, $habitacion_id, $fecha_entrada]);

    $stmt = $pdo->prepare("UPDATE habitaciones SET estado = 'ocupada' WHERE id = ?");
    $stmt->execute([$habitacion_id]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: habitaciones.php?error=fallo');
    exit;
}

header('Location: habitaciones.php?ok=1');
exit;
