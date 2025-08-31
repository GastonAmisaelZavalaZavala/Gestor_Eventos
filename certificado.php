<?php
include("conexion.php");

if (!isset($_GET['id_invitado']) || !is_numeric($_GET['id_invitado'])) {
    die("Falta o es inválido el ID del invitado.");
}

$id_invitado = (int)$_GET['id_invitado'];

$stmt_invitado = $conn->prepare("SELECT nombre, id_evento FROM invitados WHERE id = ?");
$stmt_invitado->bind_param("i", $id_invitado);
$stmt_invitado->execute();
$result_invitado = $stmt_invitado->get_result();
$invitado = $result_invitado->fetch_assoc();

if (!$invitado) {
    die("Invitado no encontrado.");
}

$nombre_participante = htmlspecialchars($invitado['nombre']);
$id_evento = (int)$invitado['id_evento']; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Certificado de Participación</title>
<style>
    body {
        font-family: 'Times New Roman', serif;
        background-color: #f4f4f4;
        margin: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
    }
    .certificado {
        width: 900px;
        height: 650px;
        background: white;
        border: 12px solid #2c3e50;
        padding: 40px;
        position: relative;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.2);
        text-align: center;
    }
    .certificado::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 15px;
        right: 15px;
        bottom: 15px;
        border: 5px solid #f1c40f;
        pointer-events: none;
    }
    .titulo {
        font-size: 3.5em;
        color: #2c3e50;
        margin-bottom: 0;
        letter-spacing: 3px;
    }
    .subtitulo {
        font-size: 1.6em;
        color: #555;
        margin-top: 5px;
        font-style: italic;
    }
    .nombre-participante {
        font-size: 2.8em;
        color: #c0392b;
        font-weight: bold;
        margin: 50px 0 20px;
        text-transform: uppercase;
    }
    .texto-cuerpo {
        font-size: 1.2em;
        color: #333;
        width: 80%;
        margin: auto;
        line-height: 1.6;
    }
    .firma {
        position: absolute;
        bottom: 50px;
        left: 50px;
        font-size: 1em;
        color: #555;
        text-align: center;
    }
    .firma img {
        width: 150px;
        margin-bottom: 5px;
    }
    .btn {
        margin-top: 25px;
        padding: 12px 25px;
        background-color: #2c3e50;
        color: white;
        border: none;
        font-size: 1em;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }
    .btn:hover {
        background-color: #34495e;
    }
</style>
</head>
<body>

<div id="certificado" class="certificado">
    <h1 class="titulo">CERTIFICADO</h1>
    <p class="subtitulo">DE PARTICIPACIÓN</p>
    <h2 class="nombre-participante"><?php echo $nombre_participante; ?></h2>
    <p class="texto-cuerpo">
        Se otorga el presente certificado en reconocimiento a su valiosa participación 
        y compromiso durante este evento. Su aporte ha contribuido significativamente 
        al éxito de esta actividad.
    </p>
    <div class="firma">
        <img src="images/sello.png" alt="Firma">
        <p>Sello de verifición</p>
    </div>
</div>

<button class="btn" onclick="descargarImagen()">Descargar como Imagen</button>
    <?php if (isset($id_evento)): ?>
    <a href="ver_evento.php?id=<?php echo urlencode($id_evento); ?>" class="btn btn-secondary">Regresar</a>
    <?php endif; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function descargarImagen() {
    const certificado = document.getElementById("certificado");
    html2canvas(certificado).then(canvas => {
        const enlace = document.createElement("a");
        enlace.href = canvas.toDataURL("image/png");
        enlace.download = "certificado_<?php echo $nombre_participante; ?>.png";
        enlace.click();
    });
}
</script>

</body>
</html>
