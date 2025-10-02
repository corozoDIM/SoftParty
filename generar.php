<?php
// backend/generar.php
// Calcula horas transcurridas entre hora de ingreso (BD) y hora actual ingresada

require_once __DIR__ . '/../conexion.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($n) { return number_format((float)$n, 0, ',', '.'); }
$TARIFA_HORA = 3000; // COP por hora
$con = conectar();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$veh = null;
$msg = '';

if ($id > 0) {
    $sql = "SELECT id, nombre, identificacion, placa, tipo, hora, contacto
            FROM vehiculo
            WHERE id = $id
            LIMIT 1";
    $rs = mysqli_query($con, $sql);
    if ($rs && mysqli_num_rows($rs) === 1) {
        $veh = mysqli_fetch_assoc($rs);
    } else {
        $msg = 'Vehículo no encontrado.';
    }
} else {
    $msg = 'Falta el parámetro id.';
}

$calculo = null;

if ($veh && isset($_POST['calcular'])) {
    $ahoraInput = isset($_POST['ahora']) ? trim($_POST['ahora']) : '';
    if ($ahoraInput === '') {
        $msg = 'Por favor ingresa la hora actual.';
    } else {

        $ahoraNorm = str_replace('T', ' ', $ahoraInput);

        $ingresoRaw = (string)($veh['hora'] ?? '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $ingresoRaw)) {
            $ingresoDT = date_create($ingresoRaw);
        } else {
            $ingresoDT = date_create(date('Y-m-d') . ' ' . $ingresoRaw);
        }

        $actualDT = date_create($ahoraNorm);

        if ($ingresoDT && $actualDT) {
            $diff = $actualDT->getTimestamp() - $ingresoDT->getTimestamp();

            if ($diff < 0) $diff = -$diff;

            $minutos = (int) round($diff / 60);
            $horas = $diff / 3600.0;
            $horasRedondeadas = (int) ceil($horas);

            $calculo = [
                'ingreso' => $ingresoDT,
                'actual' => $actualDT,
                'minutos' => $minutos,
                'horas' => $horas,
                'horas_redondeadas' => $horasRedondeadas,
            ];
        } else {
            $msg = 'No se pudo interpretar la hora de ingreso o la hora actual.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Recibo - Cálculo de Horas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root { --fg:#111827; --muted:#6b7280; --border:#e5e7eb; --bg:#ffffff; --thead:#f9fafb; }
        * { box-sizing: border-box; }
        body { margin:0; background:var(--bg); color:var(--fg); font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, "Helvetica Neue", Arial, "Noto Sans"; }
        .wrap { max-width: 800px; margin: 24px auto; padding: 0 16px; }
        h1 { margin: 0 0 12px; font-size: 22px; }
        .muted { color: var(--muted); font-size: 13px; margin-bottom: 16px; }
        .card { border:1px solid var(--border); border-radius: 12px; overflow: hidden; background:#fff; }
        .section { padding: 16px; border-bottom: 1px solid var(--border); }
        .grid { display:grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        table { width:100%; border-collapse: collapse; }
        th, td { text-align:left; padding:8px 0; }
        label { display:block; margin-bottom:6px; font-weight:600; }
        input[type="datetime-local"] { padding:8px; border:1px solid var(--border); border-radius:8px; width: 100%; max-width: 260px; }
        button { padding:8px 12px; border:1px solid var(--border); background:#fff; border-radius:8px; cursor:pointer; }
        @media print { .wrap { margin:0; padding:0; } }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Generar Recibo</h1>
    <div class="muted">Calcular horas transcurridas desde la hora de ingreso.</div>

    <div class="card">
        <div class="section">
            <?php if ($msg !== ''): ?>
                <div class="muted"><?php echo e($msg); ?></div> <?php endif; ?>

            <?php if ($veh): ?>
                <div class="grid">
                    <div>
                        <strong>Vehículo ID:</strong> <?php echo e($veh['id']); ?><br>
                        <strong>Nombre:</strong> <?php echo e($veh['nombre']); ?><br>
                        <strong>Identificación:</strong> <?php echo e($veh['identificacion']); ?><br>
                        <strong>Placa:</strong> <?php echo e($veh['placa']); ?><br>
                    </div>
                    <div>
                        <strong>Tipo:</strong> <?php echo e($veh['tipo']); ?><br>
                        <strong>Hora ingreso (BD):</strong> <?php echo e($veh['hora']); ?><br>
                        <strong>Contacto:</strong> <?php echo e($veh['contacto']); ?><br>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($veh): ?>
        <div class="section">
            <form method="post">
                <label for="ahora">Hora actual</label>
                <input type="datetime-local" id="ahora" name="ahora" value="<?php echo e(date('Y-m-d\\TH:i')); ?>">
                <div style="margin-top:12px;">
                    <button type="submit" name="calcular" value="1">Calcular</button>
                </div>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($veh && $calculo): ?>
        <div class="section">
<h2 style="margin:0 0 8px; font-size:18px;">Resultado</h2>
<?php $total = $calculo['horas_redondeadas'] * $TARIFA_HORA; ?>
<table>
    <tr>
        <th style="width:240px;">Hora ingreso (interpretada)</th>
        <td><?php echo e($calculo['ingreso']->format('Y-m-d H:i')); ?></td>
    </tr>
    <tr>
        <th>Hora actual</th>
        <td><?php echo e($calculo['actual']->format('Y-m-d H:i')); ?></td>
    </tr>
    <tr>
        <th>Minutos transcurridos</th>
        <td><?php echo e($calculo['minutos']); ?> min</td>
    </tr>
    <tr>
        <th>Horas transcurridas (decimales)</th>
        <td><?php echo number_format($calculo['horas'], 2, ',', '.'); ?> h</td>
    </tr>
    <tr>
        <th>Horas para cobro (redondeo arriba)</th>
        <td><?php echo e($calculo['horas_redondeadas']); ?> h</td>
    </tr>
    <tr>
        <th>Tarifa por hora</th>
        <td>$ <?php echo money($TARIFA_HORA); ?></td>
    </tr>
    <tr>
        <th>Total a pagar</th>
        <td><strong>$ <?php echo money($total); ?></strong></td>
    </tr>
</table>
        </div>
        <?php endif; ?>
    </div>
    <button a=''>ir al pdf</button>


</body>
</html>