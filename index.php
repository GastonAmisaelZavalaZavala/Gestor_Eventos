<?php
include("conexion.php");
$result = $conn->query("SELECT * FROM eventos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Event - Plataforma</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f9f9f9;
        }

        header {
            background-color: #343a40;
            color: white;
            padding: 20px;
            text-align: center;
        }

        h1 {
            margin: 0;
            font-family: 'Georgia', serif;
            font-size: 32px;
        }

        h2 {
            margin-top: 5px;
            font-size: 18px;
            font-style: italic;
            color: #ccc;
        }

        .search-bar {
            text-align: center;
            margin: 30px 0 10px;
        }

        .search-bar input[type="text"] {
            width: 60%;
            padding: 12px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .event-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            width: 260px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }

        .card p {
            margin: 8px 0;
            color: #555;
            font-size: 14px;
        }

        .card .descripcion {
            font-size: 13px;
            color: #777;
        }

        .card a {
            text-decoration: none;
            color: white;
            background-color: #808488ff;
            padding: 8px 14px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 12px;
            transition: background-color 0.3s;
        }

        .card a:hover {
            background-color: #484a4dff;
        }

        .footer-buttons {
            text-align: center;
            margin: 40px 0;
        }

        .footer-buttons a {
            text-decoration: none;
            margin: 0 20px;
            font-weight: bold;
            color: #333;
            font-size: 16px;
        }

        .footer-buttons a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>

<header>
    <h1>Event</h1>
    <h2>Tu plataforma para eventos escolares</h2>
</header>

<div class="search-bar">
    <input type="text" placeholder="Buscar evento..." id="searchInput">
</div>

<div class="event-grid" id="eventContainer">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['nombre_evento']); ?></h3>
            <p><strong><?php echo htmlspecialchars($row['organizador']); ?></strong></p>
            <p class="descripcion"><?php echo substr(htmlspecialchars($row['descripcion']), 0, 100); ?>...</p>
            <a href="ver_evento.php?id=<?php echo $row['id']; ?>">Ver evento</a>
                <?php
            $id_evento = (int)$row['id'];
            $conf = $conn->query("SELECT nombre, invitados_extra FROM confirmaciones WHERE id_evento = $id_evento AND asistira = 'si'");

        ?>


        </div>
    <?php } ?>
</div>

<div class="footer-buttons">
    <a href="crear_evento.php">Crear evento</a>
    <a href="escanear_evento.php">Escanear evento</a>
</div>

<script>
document.getElementById("searchInput").addEventListener("input", function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        const title = card.querySelector("h3").textContent.toLowerCase();
        card.style.display = title.includes(searchTerm) ? "block" : "none";
    });
});
</script>

</body>
</html>
