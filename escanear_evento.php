<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Escanear evento</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap');

        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: linear-gradient(135deg, #959697ff 0%, #454347ff 100%);
            color: #fff;
            margin: 0;
            padding: 0 20px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        h1 {
            margin-top: 40px;
            font-weight: 700;
            font-size: 2.5rem;
            text-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }

        #reader {
            margin-top: 30px;
            width: 320px;
            max-width: 100%;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        #resultado {
            margin-top: 24px;
            font-size: 1.25rem;
            font-weight: 600;
            padding: 12px 24px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            min-height: 50px;
            width: 320px;
            max-width: 100%;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.2);
        }

        a#volver {
            margin-top: 40px;
            background-color: #9b8d8cff;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            padding: 14px 36px;
            border-radius: 40px;
            box-shadow: 0 4px 16px rgba(235, 230, 230, 0.6);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        a#volver:hover {
            background-color: #635e5dff;
            box-shadow: 0 6px 22px rgba(5, 1, 1, 0.8);
        }

        .img-container {
            margin-top: 40px;
            width: 150px;
            max-width: 80vw;
        }

        .img-container img {
            width: 100%;
            filter: drop-shadow(0 3px 6px rgba(0,0,0,0.4));
        }

        @media (max-width: 400px) {
            #reader, #resultado {
                width: 90vw;
            }
        }
    </style>
</head>
<body>

    <h1>Escanear código QR del evento</h1>

    <div id="reader"></div>

    <div id="resultado">Esperando escaneo...</div>

    <a href="index.php" id="volver">Volver a eventos</a>


<script>
    function onScanSuccess(decodedText, decodedResult) {
        document.getElementById('resultado').innerText = "Evento escaneado: " + decodedText;
        html5QrcodeScanner.clear();

    }

    function onScanError(errorMessage) {}

    var html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { fps: 10, qrbox: 250 }, false);
    html5QrcodeScanner.render(onScanSuccess, onScanError);
</script>

</body>
</html>
