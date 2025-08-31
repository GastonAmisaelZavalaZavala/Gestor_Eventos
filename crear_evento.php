<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Evento</title>
    <style>
        body {
            background-color: #f4f6f8;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            margin-top: 40px;
            color: #333;
            font-family: 'Georgia', serif;
        }

        .form-container {
            max-width: 500px;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .form-container label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
            text-align: left;
        }

        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container input[type="date"],
        .form-container input[type="time"],
        .form-container textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        .form-container textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-container input[type="submit"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background: linear-gradient(to right, #949aa1ff, #5e6164ff);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .form-container input[type="submit"]:hover {
            background: linear-gradient(to right, #3e4144ff, #bcc4ccff);
        }

        @media (max-width: 600px) {
            .form-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <h1>Crear nuevo evento</h1>

    <div class="form-container">
        <form action="guardar_evento.php" method="post">
            <label for="nombre_evento">Nombre del evento</label>
            <input type="text" id="nombre_evento" name="nombre_evento" required>

            <label for="organizador">Nombre del organizador</label>
            <input type="text" id="organizador" name="organizador" required>

            <label for="invitados">Número de invitados</label>
            <input type="number" id="invitados" name="invitados" required min="1" max="200">

            <label for="fecha">Fecha del evento</label>
            <input type="date" id="fecha" name="fecha" required>

            <label for="hora">Hora del evento</label>
            <input type="time" id="hora" name="hora" required>

            <label for="descripcion">Descripción del evento</label>
            <textarea id="descripcion" name="descripcion" required placeholder="Escribe aquí una breve descripción..."></textarea>

            <input type="submit" value="Crear evento">
        </form>
    </div>

</body>
</html>
