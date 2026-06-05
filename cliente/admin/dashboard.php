<?php
session_start();
if($_SESSION['rol']!="admin"){
  header("Location: ../login.html");
}
$conn = new mysqli("localhost","root","","salon");
?>

<h2>Panel administrador</h2>

<table border="1">
<tr>
<th>Cliente</th><th>Servicio</th><th>Fecha</th><th>Hora</th><th>Estado</th>
</tr>

<?php
$r=$conn->query("SELECT citas.*,usuarios.nombre FROM citas JOIN usuarios ON usuarios.id=citas.usuario_id");
while($c=$r->fetch_assoc()){
  echo "<tr>
  <td>{$c['nombre']}</td>
  <td>{$c['servicio']}</td>
  <td>{$c['fecha']}</td>
  <td>{$c['hora']}</td>
  <td>{$c['estado']}</td>
  </tr>";
}
?>
</table>
