<?php
session_start();
include "conexion.php";

/* ===== Seguridad admin ===== */
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
  header("Location: login.html");
  exit;
}

/* ===== Filtro por estado ===== */
$filtro = $_GET['estado'] ?? 'todas';

$sql = "SELECT * FROM citas";
if ($filtro !== 'todas') {
  $sql .= " WHERE estado = ?";
}
$sql .= " ORDER BY fecha_registro DESC";

$stmt = $conn->prepare($sql);
if ($filtro !== 'todas') {
  $stmt->bind_param("s", $filtro);
}
$stmt->execute();
$resultado = $stmt->get_result();

/* ===== Fecha y hora actual ===== */
$ahora = new DateTime("now");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Citas | Administración</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/styles.css">
</head>

<body class="bg-light">

<div class="container py-5 admin-panel">

<!-- ===== HEADER ===== -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Citas (Administración)</h2>
  <a href="panel_admin.php" class="btn btn-secondary">Volver</a>
</div>

<!-- ===== FILTROS ===== -->
<div class="mb-3 d-flex gap-2">
  <a href="citas_admin.php?estado=todas" class="btn btn-outline-dark btn-sm">Todas</a>
  <a href="citas_admin.php?estado=pendiente" class="btn btn-outline-warning btn-sm">Pendientes</a>
  <a href="citas_admin.php?estado=aprobada" class="btn btn-outline-success btn-sm">Aprobadas</a>
  <a href="citas_admin.php?estado=rechazada" class="btn btn-outline-danger btn-sm">Rechazadas</a>

  <!-- Mantiene el filtro actual -->
  <a href="citas_admin.php<?= isset($_GET['estado']) ? '?estado='.$_GET['estado'] : '' ?>"
     class="btn btn-outline-primary btn-sm">
     Actualizar
  </a>
</div>

<!-- ===== TABLA ===== -->
<table class="table table-bordered table-hover align-middle">
<thead class="table-light">
<tr>
  <th>Cliente</th>
  <th>Correo</th>
  <th>Servicios</th>
  <th>Fecha</th>
  <th>Horario</th>
  <th>Estado</th>
  <th>Acciones</th>
</tr>
</thead>

<tbody>

<?php if ($resultado->num_rows === 0): ?>
<tr>
  <td colspan="7" class="text-center text-muted">
    No hay citas registradas
  </td>
</tr>
<?php else: ?>

<?php while ($cita = $resultado->fetch_assoc()): ?>

<?php
/* ===== Estado (compatible PHP 7) ===== */
$estado = $cita['estado'];

if ($estado === 'pendiente') {
  $badge = 'badge bg-warning text-dark';
} elseif ($estado === 'aprobada') {
  $badge = 'badge bg-success';
} elseif ($estado === 'rechazada') {
  $badge = 'badge bg-danger';
} elseif ($estado === 'realizada') {
  $badge = 'badge bg-secondary';
} else {
  $badge = 'badge bg-light text-dark';
}

/* ===== Fecha + hora de la cita ===== */
$fechaHoraCita = new DateTime($cita['fecha'] . ' ' . $cita['horario']);
$yaPaso = $fechaHoraCita <= $ahora;
?>

<tr>

<!-- CLIENTE -->
<td class="fw-semibold text-nowrap">
  <?= htmlspecialchars($cita['nombre']) ?>
</td>

<!-- CORREO -->
<td class="text-nowrap">
  <?= htmlspecialchars($cita['correo']) ?>
</td>

<!-- SERVICIOS EN LISTA -->
<td>
  <ul class="mb-0 ps-3">
    <?php
      $servicios = explode(" | ", $cita['servicios']);
      foreach ($servicios as $serv) {
        echo "<li>" . htmlspecialchars($serv) . "</li>";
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

<!-- ACCIONES -->
<td>

<?php if ($estado === 'pendiente'): ?>

  <a href="cambiar_estado.php?id=<?= $cita['id'] ?>&estado=aprobada"
     class="btn btn-success btn-sm">
     Aprobar
  </a>

  <a href="cambiar_estado.php?id=<?= $cita['id'] ?>&estado=rechazada"
     class="btn btn-danger btn-sm">
     Rechazar
  </a>

<?php elseif ($estado === 'aprobada' && $yaPaso): ?>

  <a href="cambiar_estado.php?id=<?= $cita['id'] ?>&estado=realizada"
     class="btn btn-outline-primary btn-sm">
     Servicio realizado
  </a>

<?php elseif ($estado === 'aprobada' && !$yaPaso): ?>

  <span class="text-muted">Aún no ocurre</span>

<?php else: ?>

  <span class="text-muted">Sin acciones</span>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>
<?php endif; ?>

</tbody>
</table>

</div>

<!-- ===== AUTO ACTUALIZACIÓN CADA 30 SEGUNDOS ===== -->
<script>
  setInterval(() => {
    window.location.reload();
  }, 30000);
</script>

</body>
</html>