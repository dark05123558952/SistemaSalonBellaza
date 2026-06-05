<?php
include "conexion.php";

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$usuario = $_POST['usuario'];
$correo = $_POST['correo'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$check = $conn->query("SELECT id FROM usuarios WHERE usuario='$usuario'");
if($check->num_rows > 0){
  echo "usuario_existe";
  exit;
}

// SIEMPRE registra como usuario normal
$rol = "usuario";

$conn->query("INSERT INTO usuarios(nombre,apellido,usuario,correo,password,rol)
VALUES('$nombre','$apellido','$usuario','$correo','$password','$rol')");

echo "ok";
?>
