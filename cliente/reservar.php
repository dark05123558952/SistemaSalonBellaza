<?php
session_start();
if($_SESSION['rol']!="cliente"){
  header("Location: ../login.html");
}
?>

<h2>Hola <?=$_SESSION['nombre']?></h2>

<form action="guardar_cita.php" method="POST">
  <input name="servicio" placeholder="Servicio" required>
  <input type="date" name="fecha" required>
  <input type="time" name="hora" required>
  <button>Reservar cita</button>
</form>