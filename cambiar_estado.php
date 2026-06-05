<?php
include "conexion.php";
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
  header("Location: login.html");
  exit;
}

$id = $_GET['id'] ?? null;
$estado = $_GET['estado'] ?? null;

$permitidos = ['aprobada','rechazada','realizada'];

if ($id && in_array($estado, $permitidos)) {
  $stmt = $conn->prepare("UPDATE citas SET estado=? WHERE id=?");
  $stmt->bind_param("si", $estado, $id);
  $stmt->execute();
}

header("Location: citas_admin.php");
exit;
