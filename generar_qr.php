<?php
require_once 'phpqrcode/qrlib.php';
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_evento = (int)$_POST['id_evento'];

    $permitir_invitados_extra = isset($_POST['permitir_invitados_extra']) ? (int)$_POST['permitir_invitados_extra'] : 0;
    $max_extra = isset($_POST['max_extra']) ? (int)$_POST['max_extra'] : 0;

    $stmt = $conn->prepare("UPDATE eventos SET permitir_invitados_extra = ?, invitados = ? WHERE id = ?");
    $stmt->bind_param("iii", $permitir_invitados_extra, $max_extra, $id_evento);
    $stmt->execute();
    $stmt->close();

    $nombreArchivo = "qr_evento_" . $id_evento . ".png";
    $rutaCarpeta = __DIR__ . "/temp/";
    $rutaArchivo = $rutaCarpeta . $nombreArchivo;

    if (!file_exists($rutaCarpeta)) {
        mkdir($rutaCarpeta, 0777, true);
    }

    $ip_local = "192.168.1.72";
    $enlaceQR = "http://$ip_local/Gestor_Eventos/confirmar.php?id_evento=$id_evento";

    QRcode::png($enlaceQR, $rutaArchivo, QR_ECLEVEL_L, 5);

    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Invitación generada</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #ddd 0%, #333 100%);
                height: 100vh;
                margin: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                color: #333;
            }
            .container {
                background: #fff;
                padding: 30px 40px;
                border-radius: 16px;
                box-shadow: 0 12px 25px rgba(0,0,0,0.15);
                text-align: center;
                max-width: 360px;
                width: 90vw;
            }
            h2 {
                margin-bottom: 15px;
                color: #222;
                font-weight: 700;
                font-size: 1.8rem;
            }
            p {
                font-size: 1rem;
                margin-bottom: 25px;
                color: #555;
            }
            img {
                width: 220px;
                height: 220px;
                border-radius: 12px;
                box-shadow: 0 8px 15px rgba(0,0,0,0.1);
                transition: transform 0.3s ease;
                cursor: pointer;
            }
            img:hover {
                transform: scale(1.05);
            }
            .btn {
                display: inline-block;
                margin: 15px 10px 0;
                padding: 12px 28px;
                font-weight: 600;
                text-decoration: none;
                color: white;
                background-color: #524452ff;
                border-radius: 10px;
                box-shadow: 0 6px 12px rgba(138, 148, 158, 0.66);
                transition: background-color 0.3s ease, box-shadow 0.3s ease;
            }
            .btn:hover {
                background-color: #524452ff;
                box-shadow: 0 8px 18px rgba(138, 148, 158, 0.66);
            }
            a.btn-secondary {
                background-color: #6c757d;
                box-shadow: 0 6px 12px rgba(108, 117, 125, 0.4);
            }
            a.btn-secondary:hover {
                background-color: #495057;
                box-shadow: 0 8px 18px rgba(73, 80, 87, 0.6);
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Invitación generada</h2>
            <p>Escanea este código QR o compártelo con tu invitado:</p>
            <a href='temp/$nombreArchivo' download='invitacion_$id_evento.png'>
                <img src='temp/$nombreArchivo' alt='Código QR'>
            </a>
            <br>
            <a href='temp/$nombreArchivo' download='invitacion_$id_evento.png' class='btn'>Descargar invitación</a>
            <a href='index.php' class='btn btn-secondary'>Volver al inicio</a>
        </div>
    </body>
    </html>";
    exit;
} else {
    echo "Acceso no permitido.";
}
?>
