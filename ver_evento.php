<?php
include("conexion.php");

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Falta o es inválido el ID del evento.");
}

$id_evento = (int)$_GET['id'];

$stmt_evento = $conn->prepare("SELECT * FROM eventos WHERE id = ?");
$stmt_evento->bind_param("i", $id_evento);
$stmt_evento->execute();
$result_evento = $stmt_evento->get_result();
$evento = $result_evento->fetch_assoc();

if (!$evento) {
    die("Evento no encontrado.");
}

$stmt_invitados = $conn->prepare("SELECT id, nombre, carrera, semestre, fecha, hora, asiento FROM invitados WHERE id_evento = ?");
$stmt_invitados->bind_param("i", $id_evento);
$stmt_invitados->execute();
$invitados = $stmt_invitados->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($evento['nombre_evento']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        h2 {
            text-align: center;
            font-family: Georgia, serif;
            font-size: 28px;
            margin-top: 20px;
        }

        .organizador {
            text-align: center;
            font-style: italic;
            color: #333;
        }

        .descripcion {
            text-align: center;
            font-style: italic;
            color: #666;
            margin: 20px auto;
            max-width: 80%;
            white-space: pre-line;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 90%;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: #444;
            color: white;
        }

        .eliminar {
            text-align: right;
            margin: 30px 5%;
        }

        .eliminar a {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .eliminar a:hover {
            text-decoration: underline;
        }

        .generar-certificado {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<header>
    <div>
        <a href="index.php">Inicio</a>
        <a href="enviar_invitacion.php?id=<?php echo $evento['id']; ?>">Invitación</a>
        <a href="dashboard.php?id=<?php echo $evento['id']; ?>">Crear dashboard</a>
    </div>
</header>

<h2><?php echo htmlspecialchars($evento['nombre_evento']); ?></h2>
<p class="organizador"><?php echo htmlspecialchars($evento['organizador']); ?></p>
<div class="descripcion"><?php echo nl2br(htmlspecialchars($evento['descripcion'])); ?></div>

<table>
    <tr>
        <th>Nombre del invitado</th>
        <th>Carrera</th>
        <th>Semestre</th>
        <th>Fecha</th>
        <th>Hora</th>
        <th>Asiento/s</th>
        <th>Acciones</th> </tr>
    <?php while ($row = $invitados->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['carrera']); ?></td>
            <td><?php echo htmlspecialchars($row['semestre']); ?></td>
            <td><?php echo htmlspecialchars($row['fecha']); ?></td>
            <td><?php echo htmlspecialchars($row['hora']); ?></td>
            <td><?php echo htmlspecialchars($row['asiento']); ?></td>
            <td>
                <a class="generar-certificado" href="certificado.php?id_invitado=<?php echo $row['id']; ?>">Generar Certificado</a>
            </td>
        </tr>
    <?php } ?>
</table>

<div class="eliminar">
    <a href="eliminar_evento.php?id=<?php echo $id_evento; ?>" onclick="return confirm('¿Seguro que deseas eliminar este evento?')">Eliminar evento</a>
</div>

</body>
</html>