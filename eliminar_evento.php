<?php
include("conexion.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID inválido.");
}

$id_evento = (int)$_GET['id'];

$stmt_invitados = $conn->prepare("DELETE FROM invitados WHERE id_evento = ?");
$stmt_invitados->bind_param("i", $id_evento);
$stmt_invitados->execute();

$stmt_evento = $conn->prepare("DELETE FROM eventos WHERE id = ?");
$stmt_evento->bind_param("i", $id_evento);

if ($stmt_evento->execute()) {

    header("Location: index.php?mensaje=evento_eliminado");
    exit;
} else {
    echo "Ocurrió un error al eliminar el evento.";
}
?>
