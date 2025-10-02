<?php

require_once __DIR__ . '/conexion.php';


$conex = conectar();

$sql = "SELECT id, nombre, identificacion, placa, tipo, hora, contacto FROM vehiculo ORDER BY id DESC";
$rsql = mysqli_query($conex, $sql);

// Helper para escapar HTML
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Vehículos</title>
    <style>
        :root { --fg:#111827; --muted:#6b7280; --border:#e5e7eb; --bg:#ffffff; --thead:#f9fafb; }
        * { box-sizing: border-box; }
        body { margin:0; background:var(--bg); color:var(--fg); font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, "Helvetica Neue", Arial, "Noto Sans"; }
        .wrap { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        h1 { margin: 0 0 12px; font-size: 22px; }
        .muted { color: var(--muted); font-size: 13px; margin-bottom: 16px; }
        .card { border:1px solid var(--border); border-radius: 12px; overflow: hidden; background:#fff; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: var(--thead); text-align: left; padding: 12px; border-bottom:1px solid var(--border); font-weight: 600; }
        tbody td { padding: 12px; border-bottom:1px solid var(--border); }
        .empty { padding: 16px; }
        @media print { .wrap { margin:0; padding:0; } }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Parqueadero - Vehículos</h1>
    <div class="muted">Mostrando datos de la tabla <code>vehiculo</code> de la base de datos <code>soft</code>.</div>

    <div class="card">
        <?php if ($rsql && mysqli_num_rows($rsql) > 0): ?>
            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Identificación</th>
                    <th>Placa</th>
                    <th>Tipo</th>
                    <th>Hora</th>
                    <th>Contacto</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($rsql)): ?>
                    <tr>
                        <td><?php echo e($row['id']); ?></td>
                        <td><?php echo e($row['nombre']); ?></td>
                        <td><?php echo e($row['identificacion']); ?></td>
                        <td><?php echo e($row['placa']); ?></td>
                        <td><?php echo e($row['tipo']); ?></td>
                        <td><?php echo e($row['hora']); ?></td>
                        <td><?php echo e($row['contacto']); ?></td>
                        <td class="print">
    <a href="backend/generar.php?id=<?php echo e($row['id']); ?>">generar recibo</a>
</td>x
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">No hay registros para mostrar.</div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>