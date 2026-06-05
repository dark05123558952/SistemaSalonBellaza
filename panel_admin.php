<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
  header("Location: login.html");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel Administrador</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
  <h2 class="mb-4">Panel de Administración</h2>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h5>Gestión de citas</h5>
          <p>Aprobar o rechazar citas pendientes</p>
          <a href="citas_admin.php" class="btn btn-primary">Ver citas</a>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <h5>Gestión de usuarios</h5>
          <p>Ver usuarios y administradores</p>
          <a href="usuarios_admin.php" class="btn btn-secondary">Ver usuarios</a>
        </div>
      </div>
    </div>
  </div>

  <!-- CERRAR SESIÓN CORRECTO -->
  <a href="logout.php" class="btn btn-danger mt-4">Cerrar sesión</a>
</div>

</body>
</html>