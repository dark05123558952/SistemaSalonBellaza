<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
  header("Location: login.html");
  exit;
}

$id = $_POST['id'] ?? null;
$accion = $_POST['accion'] ?? 'actualizar';

if (!$id) {
  header("Location: usuarios_admin.php");
  exit;
}

/* ===== ELIMINAR ===== */
if ($accion === 'eliminar') {
  $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  header("Location: usuarios_admin.php");
  exit;
}

/* ===== ACTUALIZAR ROL ===== */
$rol = $_POST['rol'] ?? 'usuario';

$stmt = $conn->prepare("UPDATE usuarios SET rol=? WHERE id=?");
$stmt->bind_param("si", $rol, $id);
$stmt->execute();

header("Location: usuarios_admin.php");
