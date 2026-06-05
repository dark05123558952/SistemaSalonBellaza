<?php
include "conexion.php";
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$res = $conn->query("SELECT * FROM usuarios WHERE usuario='$usuario'");

if ($res->num_rows == 0) {
  echo "error";
  exit;
}

$row = $res->fetch_assoc();

if (password_verify($password, $row['password'])) {

  // ===== SESIÓN COMPLETA =====
  $_SESSION['usuario'] = $row['usuario'];
  $_SESSION['rol'] = $row['rol'];
  $_SESSION['nombre'] = $row['nombre'] . " " . $row['apellido'];
  $_SESSION['correo'] = $row['correo'];

  // devolver rol
  echo $row['rol'];

} else {
  echo "error";
}