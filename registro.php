<?php
$conn = new mysqli('localhost', 'root', '', 'soft');

if ($conn->connect_error) die("Error de conexión: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $identificacion = intval($_POST['identificacion']);
    $contacto = intval($_POST['contacto']);
    $placa = $conn->real_escape_string($_POST['placa']);
    $tipo = $conn->real_escape_string($_POST['tipo_vehiculo']);
    
    if (!preg_match('/^([01]?[0-9]|2[0-3]):[0-5][0-9]$/', $_POST['hora'])) {
        die("Formato de hora inválido.");
    }
    $hora = date('Y-m-d') . ' ' . $_POST['hora'] . ':00';

    $sql = "INSERT INTO vehiculo (nombre, identificacion, contacto, placa, tipo, hora) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siisss", $nombre, $identificacion, $contacto, $placa, $tipo, $hora);
    
    if ($stmt->execute()) {
        header("Location: ../Frontend/registro.html?status=success");
    } else {
        header("Location: ../Frontend/registro.html?status=error");
    }
    
    $stmt->close();
}

$conn->close();
?>
