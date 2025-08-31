<?php 
include("conexion.php");
require 'phpqrcode/qrlib.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_evento = isset($_POST['id_evento']) ? intval($_POST['id_evento']) : 0;
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $carrera = isset($_POST['carrera']) ? trim($_POST['carrera']) : '';
    $semestre = isset($_POST['semestre']) ? trim($_POST['semestre']) : '';
    $grupo = isset($_POST['grupo']) ? trim($_POST['grupo']) : '';
    $invitados_extra = isset($_POST['invitados_extra']) ? intval($_POST['invitados_extra']) : 0;

    $fecha = date('Y-m-d');
    $hora = date('H:i:s');


    if ($id_evento <= 0 || $nombre === '' || $carrera === '' || $semestre === '' || $grupo === '') {
        die("Faltan datos obligatorios o son inválidos.");
    }

    $semestre_grupo = $semestre . " " . $grupo;

    $asiento = 1;
    while (true) {
        $stmt_check = $conn->prepare("SELECT COUNT(*) AS cuenta FROM invitados WHERE id_evento = ? AND asiento = ?");
        if (!$stmt_check) {
            die("Error preparando consulta asiento: " . $conn->error);
        }
        $stmt_check->bind_param("ii", $id_evento, $asiento);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();
        $row_check = $res_check->fetch_assoc();
        $stmt_check->close();

        if ($row_check['cuenta'] == 0) {
            break;
        }
        $asiento++;
    }
    $query = "INSERT INTO invitados (id_evento, nombre, carrera, semestre, fecha, hora, asiento, invitados_extra)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    if (!$stmt->bind_param(
        "isssssii",
        $id_evento,
        $nombre,
        $carrera,
        $semestre_grupo,
        $fecha,
        $hora,
        $asiento,
        $invitados_extra
    )) {
        die("Error en bind_param: " . $stmt->error);
    }

    if (!$stmt->execute()) {
        die("Error al ejecutar la consulta: " . $stmt->error);
    }

    $id_invitado = $stmt->insert_id;

    if (!$id_invitado) {
        die("No se pudo obtener el ID del invitado insertado.");
    }
    $stmt_evento = $conn->prepare("SELECT nombre_evento FROM eventos WHERE id = ?");
    if (!$stmt_evento) {
        die("Error en consulta evento: " . $conn->error);
    }
    $stmt_evento->bind_param("i", $id_evento);
    $stmt_evento->execute();
    $res_evento = $stmt_evento->get_result();
    $evento = $res_evento->fetch_assoc();
    $nombre_evento = $evento['nombre_evento'] ?? 'Evento';
    $stmt_evento->close();

    if (!is_dir('qrs')) {
        mkdir('qrs', 0777, true);
    }

    $contenidoQR = "Evento: $nombre_evento\nInvitado: $nombre\nCarrera: $carrera\nSemestre: $semestre_grupo\nAsiento: $asiento\nFecha: $fecha $hora";

    $ruta_qr = "qrs/invitacion_{$id_invitado}.png";

    QRcode::png($contenidoQR, $ruta_qr, QR_ECLEVEL_L, 4);

    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8" />
        <title>Invitación confirmada</title>
        <style>
            body { font-family: Arial, sans-serif; background:#f5f7fb; text-align:center; padding:40px; }
            .card { background: #fff; display: inline-block; padding: 20px; border-radius: 12px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); }
            img { margin-top: 20px; max-width: 250px; }
            a.btn {
                display: inline-block;
                margin-top: 20px;
                padding: 12px 20px;
                background: #007bff;
                color: white;
                border-radius: 8px;
                text-decoration: none;
                font-weight: bold;
                transition: background-color 0.3s;
            }
            a.btn:hover {
                background: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <h2>Invitación confirmada</h2>
            <p><strong><?php echo htmlspecialchars($nombre_evento); ?></strong></p>
            <p><?php echo htmlspecialchars($nombre); ?> — Asiento: <?php echo $asiento; ?></p>

            <img src="<?php echo $ruta_qr; ?>" alt="QR Invitación" />

            <br>
            <a class="btn" href="<?php echo $ruta_qr; ?>" download="Invitacion_<?php echo $id_invitado; ?>.png">Descargar QR</a>
        </div>
    </body>
    </html>
    <?php
    $stmt->close();
    $conn->close();
} else {
    echo "Acceso no permitido.";
}
?>
