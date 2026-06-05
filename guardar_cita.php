<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario'])) {
  echo "no_sesion";
  exit;
}

$usuario  = $_SESSION['usuario'];
$nombre   = $_SESSION['nombre'];
$correo   = $_SESSION['correo'];

$servicios = $_POST['servicios'] ?? '';
$fecha     = $_POST['fecha'] ?? '';
$horario   = $_POST['horario'] ?? '';
$total     = $_POST['total'] ?? '';

if ($servicios == '' || $fecha == '' || $horario == '') {
  echo "datos_incompletos";
  exit;
}

$stmt = $conn->prepare(
  "INSERT INTO citas (usuario, nombre, correo, servicios, fecha, horario, estado)
   VALUES (?, ?, ?, ?, ?, ?, 'pendiente')"
);

$stmt->bind_param(
  "ssssss",
  $usuario,
  $nombre,
  $correo,
  $servicios,
  $fecha,
  $horario
);

if ($stmt->execute()) {
  echo "ok";
} else {
  echo "error";
}
