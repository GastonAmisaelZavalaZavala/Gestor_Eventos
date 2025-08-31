<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_evento = trim($_POST['nombre_evento']);
    $organizador = trim($_POST['organizador']);
    $invitados = (int)$_POST['invitados'];
    $descripcion = trim($_POST['descripcion']);
    $fecha_raw = $_POST['fecha'];
    $hora_raw = $_POST['hora'];

    $fecha = $fecha_raw . ' ' . $hora_raw;  

    if ($invitados < 1 || $invitados > 200) {
        die("Error: El número de invitados debe ser entre 1 y 200.");
    }

    $stmt = $conn->prepare("INSERT INTO eventos (nombre_evento, organizador, invitados, descripcion, fecha) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $nombre_evento, $organizador, $invitados, $descripcion, $fecha);

    if ($stmt->execute()) {
        $evento_id = $stmt->insert_id;
        $stmt->close();
        $conn->close();
        header("Location: ver_evento.php?id=" . $evento_id);
        exit;
    } else {
        echo "Error al guardar el evento: " . $conn->error;
        $stmt->close();
        $conn->close();
    }
} else {
    echo "Acceso no permitido.";
}

?>