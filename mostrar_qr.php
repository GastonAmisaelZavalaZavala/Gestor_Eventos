<?php
$link = "https://www.google.com";
$qr_url = "https://chart.googleapis.com/chart?cht=qr&chs=300x300&chl=" . urlencode($link);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>QR de prueba</title>
</head>
<body>
    <h2>Invitación generada</h2>
    <p>Escanea el siguiente código QR:</p>
    <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="Código QR">
    <br><br>
    <a href="<?php echo htmlspecialchars($qr_url); ?>" download="invitacion_qr.png">Descargar invitación</a>
</body>
</html>
