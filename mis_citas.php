<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario'])) {
  header("Location: login.html");
  exit;
}

$usuario = $_SESSION['usuario'];

$stmt = $conn->prepare(
  "SELECT servicios, fecha, horario, estado 
   FROM citas 
   WHERE usuario = ? 
   ORDER BY fecha_registro DESC"
);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis citas</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">
</head>

<body class="bg-light">

<div class="container py-5">

  <!-- ===== HEADER ===== -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="titulo-citas">Mis citas</h2>

    <div class="d-flex gap-2">
      <a href="mis_citas.php" class="btn btn-outline-primary btn-sm">
        Actualizar
      </a>
      <a href="agendar_cita.php" class="btn btn-secondary btn-sm">
        Volver
      </a>
    </div>
  </div>

  <!-- ===== PANEL ===== -->
  <div class="mis-citas-panel">

    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>Servicios</th>
          <th>Fecha</th>
          <th>Horario</th>
          <th>Estado</th>
        </tr>
      </thead>

      <tbody>
      <?php if ($resultado->num_rows === 0): ?>
        <tr>
          <td colspan="4" class="text-center text-muted py-4">
            Aún no tienes citas registradas
          </td>
        </tr>
      <?php else: ?>
        <?php while ($cita = $resultado->fetch_assoc()): ?>

        <?php
          $estado = $cita['estado'];

          if ($estado === 'pendiente') {
            $badge = 'badge bg-warning';
          } elseif ($estado === 'aprobada') {
            $badge = 'badge bg-success';
          } elseif ($estado === 'rechazada') {
            $badge = 'badge bg-danger';
          } elseif ($estado === 'realizada') {
            $badge = 'badge bg-secondary';
          } else {
            $badge = 'badge bg-light text-dark';
          }
        ?>

        <tr>

          <!-- SERVICIOS EN LISTA -->
          <td>
            <ul class="lista-servicios">
              <?php
                $lista = explode(" | ", $cita['servicios']);
                foreach ($lista as $serv) {
                  echo "<li>".htmlspecialchars($serv)."</li>";
                }
              ?>
            </ul>
          </td>

          <!-- FECHA -->
          <td class="text-nowrap">
            <?= htmlspecialchars($cita['fecha']) ?>
          </td>

          <!-- HORARIO -->
          <td class="text-nowrap">
            <?= htmlspecialchars($cita['horario']) ?>
          </td>

          <!-- ESTADO -->
          <td>
            <span class="<?= $badge ?>">
              <?= strtoupper($estado) ?>
            </span>
          </td>

        </tr>
        <?php endwhile; ?>
      <?php endif; ?>
      </tbody>
    </table>

  </div>

</div>

</body>
</html>