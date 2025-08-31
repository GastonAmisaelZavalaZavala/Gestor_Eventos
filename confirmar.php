<?php
include("conexion.php");

if (!isset($_GET['id_evento']) || !is_numeric($_GET['id_evento'])) {
    die("Falta el ID del evento");
}
$id_evento = (int)$_GET['id_evento'];

$stmt = $conn->prepare("SELECT permitir_invitados_extra, invitados AS max_extra FROM eventos WHERE id = ?");
$stmt->bind_param("i", $id_evento);
$stmt->execute();
$result = $stmt->get_result();

$permite_extra = false;
$max_extra = 0;

if ($row = $result->fetch_assoc()) {
    $permite_extra = (bool)$row['permitir_invitados_extra'];
    $max_extra = (int)$row['max_extra'];
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Invitación del evento</title>
    <style>
        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .formulario {
            background-color: #e5e5e5;
            padding: 25px;
            border-radius: 25px;
            width: 350px;
            text-align: center;
        }

        h2 {
            font-family: 'Georgia', serif;
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="number"] {
            width: 90%;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 15px;
            border: none;
        }

        .fila {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 12px;
        }

        .fila input {
            width: 45%;
        }

        .boton {
            margin-top: 10px;
        }

        input[type="submit"] {
            background: linear-gradient(to right, #ccc, #888);
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            color: white;
        }

        .switch {
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="formulario">
    <h2>Invitación del evento</h2>
    <form action="guardar_confirmacion.php" method="post">
        <input type="hidden" name="id_evento" value="<?php echo $id_evento; ?>">

        <label>Nombre del invitado</label><br>
        <input type="text" name="nombre" required><br>

        <label>Carrera</label><br>
        <input type="text" name="carrera" required><br>

        <label>Semestre y Grupo</label>
        <div class="fila">
            <input type="text" name="semestre" required placeholder="Semestre">
            <input type="text" name="grupo" required placeholder="Grupo">
        </div>

        <?php if ($permite_extra): ?>
    <label>¿Quieres añadir invitados extra?</label><br>
    <div class="switch">
        <input type="checkbox" id="lleva_extra" onclick="toggleInvitados()">
    </div>

    <label>Número de invitados extra (máx: <?php echo $max_extra; ?>)</label><br>
    <input type="number" name="invitados_extra" id="num_extra" value="0" min="0" max="<?php echo $max_extra; ?>" disabled><br>
<?php else: ?>
    <input type="hidden" name="invitados_extra" value="0">
<?php endif; ?>
 
        <div class="boton">
            <input type="submit" value="Confirmar invitación">
        </div>
    </form>
</div>

<script>
    function toggleInvitados() {
        const checkbox = document.getElementById("lleva_extra");
        const input = document.getElementById("num_extra");
        input.disabled = !checkbox.checked;
        if (!checkbox.checked) {
            input.value = 0;
        }
    }
</script>

</body>
</html>
