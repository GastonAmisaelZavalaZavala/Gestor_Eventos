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

$stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM invitados WHERE id_evento = ?");
$stmt_total->bind_param("i", $id_evento);
$stmt_total->execute();
$total_invitados = $stmt_total->get_result()->fetch_assoc()['total'];

$stmt_carreras = $conn->prepare("SELECT carrera, COUNT(*) as total FROM invitados WHERE id_evento = ? GROUP BY carrera");
$stmt_carreras->bind_param("i", $id_evento);
$stmt_carreras->execute();
$carreras_data = $stmt_carreras->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt_horas = $conn->prepare("SELECT hora, COUNT(*) as total FROM invitados WHERE id_evento = ? GROUP BY hora");
$stmt_horas->bind_param("i", $id_evento);
$stmt_horas->execute();
$horas_data = $stmt_horas->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?php echo htmlspecialchars($evento['nombre_evento']); ?></title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eef2f7; margin: 0; padding: 0; }
        header { background: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: white; text-decoration: none; margin: 0 15px; font-weight: 500; }
        header a:hover { text-decoration: underline; }
        h2 { text-align: center; margin-top: 25px; color: #2c3e50; }
        .cards { display: flex; gap: 20px; justify-content: center; margin: 20px; flex-wrap: wrap; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); min-width: 200px; text-align: center; transition: transform 0.2s ease; }
        .card:hover { transform: translateY(-5px); }
        .card h3 { margin: 0; font-size: 26px; color: #3498db; }
        .card p { color: #555; margin-top: 5px; }
        .charts { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin: 20px; }
        canvas { background: white; padding: 15px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); max-width: 350px; }
    </style>
</head>
<body>

<header>
    <div>
        <a href="index.php">Inicio</a>
    <?php if (isset($id_evento)): ?>
    <a href="ver_evento.php?id=<?php echo urlencode($id_evento); ?>" class="btn btn-secondary">Regresar</a>
    <?php endif; ?>

        <a href="dashboard_evento.php?id=<?php echo $evento['id']; ?>">Dashboard</a>
    </div>
</header>

<h2>Dashboard - <?php echo htmlspecialchars($evento['nombre_evento']); ?></h2>

<div class="cards">
    <div class="card">
        <h3><?php echo $total_invitados; ?></h3>
        <p>Total de invitados</p>
    </div>
    <div class="card">
        <h3><?php echo count($carreras_data); ?></h3>
        <p>Carreras diferentes</p>
    </div>
</div>

<div class="charts">
    <canvas id="chartCarreras" width="350" height="250"></canvas>
    <canvas id="chartHoras" width="350" height="250"></canvas>
</div>

<script>
    const carrerasLabels = <?php echo json_encode(array_column($carreras_data, 'carrera')); ?>;
    const carrerasValues = <?php echo json_encode(array_column($carreras_data, 'total')); ?>;
    const horasLabels = <?php echo json_encode(array_column($horas_data, 'hora')); ?>;
    const horasValues = <?php echo json_encode(array_column($horas_data, 'total')); ?>;

    new Chart(document.getElementById('chartCarreras'), {
        type: 'pie',
        data: {
            labels: carrerasLabels,
            datasets: [{
                label: 'Invitados por carrera',
                data: carrerasValues,
                backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#8E44AD']
            }]
        },
        options: { responsive: false }
    });

    new Chart(document.getElementById('chartHoras'), {
        type: 'bar',
        data: {
            labels: horasLabels,
            datasets: [{
                label: 'Invitados por hora',
                data: horasValues,
                backgroundColor: '#36A2EB'
            }]
        },
        options: { responsive: false }
    });
</script>

</body>
</html>
