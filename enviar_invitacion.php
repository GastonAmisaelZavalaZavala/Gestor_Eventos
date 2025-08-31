<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    die("Falta el ID del evento");
}

$id_evento = (int)$_GET['id'];

$sql = "SELECT nombre_evento, organizador, fecha, descripcion FROM eventos WHERE id = $id_evento";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Evento no encontrado");
}

$evento = $result->fetch_assoc();
$conn->close();

$fecha = date("Y-m-d", strtotime($evento['fecha']));
$hora = date("H:i", strtotime($evento['fecha']));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Enviar invitación</title>
    <style>
        body {
            background-color: #fefefe;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .formulario {
            background-color: #e5e5e5;
            border-radius: 25px;
            width: 300px;
            padding: 25px;
            text-align: center;
        }

        .formulario h2 {
            font-family: 'Georgia', serif;
            font-weight: bold;
            margin-bottom: 20px;
        }

        input[type="email"],
        input[type="time"],
        input[type="date"],
        textarea,
        input[type="number"] {
            width: 90%;
            padding: 8px;
            border-radius: 15px;
            border: none;
            margin-bottom: 10px;
        }

        textarea {
            resize: none;
        }

        .opciones {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .boton {
            margin-top: 15px;
        }

        .boton input[type="submit"] {
            padding: 10px 20px;
            border-radius: 20px;
            background: linear-gradient(to right, #ccc, #888);
            border: none;
            cursor: pointer;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 5px;
        }
    </style>
</head>
<body>

<div class="formulario">
    <h2>Envío de invitación</h2>
    <form action="generar_qr.php" method="post">
        <input type="hidden" name="id_evento" value="<?php echo $id_evento; ?>">

        <label>Hora:</label><br>
        <input type="time" name="hora" value="<?php echo $hora; ?>" readonly><br>

        <label>Fecha:</label><br>
        <input type="date" name="fecha" value="<?php echo $fecha; ?>" readonly><br>

        <label>Descripción del evento:</label><br>
        <textarea name="descripcion" rows="2" readonly><?php echo $evento['descripcion']; ?></textarea><br>

        <label>¿Quieres que lleve invitados extra?</label><br>
        <div class="opciones">
            <label class="radio-label">
                <input type="radio" name="permitir_invitados_extra" value="1" onclick="document.getElementById('num_extras').disabled = false;" required> Sí
            </label>
            <input type="number" name="num_extras" id="num_extras" placeholder="Num. invitados extra" min="0" disabled>
            <label class="radio-label">
                <input type="radio" name="permitir_invitados_extra" value="0" onclick="document.getElementById('num_extras').disabled = true;"> No
            </label>
        </div>

        <div class="boton">
            <input type="submit" value="Enviar invitación">
        </div>
    </form>
</div>

</body>
</html>
