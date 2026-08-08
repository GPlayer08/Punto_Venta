<?php
require 'config.php';

// Trae los 3 tipos de habitación junto con cada habitación física de ese tipo
$sql = "SELECT h.id, h.numero_habitacion, h.estado, t.id AS tipo_id, t.nombre AS tipo_nombre,
               t.descripcion, t.precio_noche
        FROM habitaciones h
        JOIN tipos_habitacion t ON h.tipo_id = t.id
        ORDER BY t.id, h.numero_habitacion";
$stmt = $pdo->query($sql);
$habitaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Agrupa por tipo para mostrar los 3 bloques
$grupos = [];
foreach ($habitaciones as $h) {
    $grupos[$h['tipo_id']]['nombre'] = $h['tipo_nombre'];
    $grupos[$h['tipo_id']]['descripcion'] = $h['descripcion'];
    $grupos[$h['tipo_id']]['precio_noche'] = $h['precio_noche'];
    $grupos[$h['tipo_id']]['habitaciones'][] = $h;
}

$logueado = isset($_SESSION['usuario_id']);
$mensaje = $_GET['ok'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Habitaciones disponibles</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="contenedor">
    <nav>
        <a href="registro.php">Registro</a>
        <?php if ($logueado): ?>
            <a href="logout.php">Cerrar sesión (<?= htmlspecialchars($_SESSION['usuario_nombre']) ?>)</a>
        <?php else: ?>
            <a href="login.php">Iniciar sesión</a>
        <?php endif; ?>
        <a href="habitaciones.php">Ver habitaciones</a>
    </nav>

    <h1>Tipos de habitación</h1>

    <?php if ($mensaje === '1'): ?>
        <div class="mensaje-exito">Reservación creada correctamente.</div>
    <?php endif; ?>

    <?php if (!$logueado): ?>
        <div class="mensaje-error">
            Debes <a href="login.php">iniciar sesión</a> para poder reservar una habitación.
        </div>
    <?php endif; ?>

    <?php foreach ($grupos as $tipoId => $grupo): ?>
        <div class="tarjeta tipo-grupo">
            <h2><?= htmlspecialchars($grupo['nombre']) ?> — $<?= number_format($grupo['precio_noche'], 2) ?> / noche</h2>
            <p><?= htmlspecialchars($grupo['descripcion']) ?></p>

            <table>
                <thead>
                    <tr>
                        <th>Número de habitación</th>
                        <th>Precio por noche</th>
                        <th>Estado</th>
                        <?php if ($logueado): ?><th>Reservar</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($grupo['habitaciones'] as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['numero_habitacion']) ?></td>
                        <td>$<?= number_format($grupo['precio_noche'], 2) ?></td>
                        <td class="estado-<?= $h['estado'] ?>"><?= htmlspecialchars(ucfirst($h['estado'])) ?></td>
                        <?php if ($logueado): ?>
                        <td>
                            <?php if ($h['estado'] === 'disponible'): ?>
                                <form method="POST" action="procesar_reserva.php" style="display:flex; gap:8px; align-items:center;">
                                    <input type="hidden" name="habitacion_id" value="<?= $h['id'] ?>">
                                    <input type="date" name="fecha_entrada" min="<?= date('Y-m-d') ?>" required>
                                    <button type="submit">Reservar</button>
                                </form>
                            <?php else: ?>
                                No disponible
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>
