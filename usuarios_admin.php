<?php
session_start();
include "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
  header("Location: login.html");
  exit;
}

/* ===== ACCIONES ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  /* ELIMINAR */
  if ($_POST['accion'] === 'eliminar') {
    if ($_POST['usuario'] !== $_SESSION['usuario']) {
      $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
      $stmt->bind_param("i", $_POST['id']);
      $stmt->execute();
    }
  }

  /* GUARDAR (NUEVO / EDITAR) */
  if ($_POST['accion'] === 'guardar') {

    $nombre   = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $usuario  = $_POST['usuario'];
    $correo   = $_POST['correo'];
    $rol      = $_POST['rol'];

    /* NUEVO */
    if ($_POST['id'] === '') {
      $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
      $stmt = $conn->prepare(
        "INSERT INTO usuarios (nombre,apellido,usuario,correo,password,rol)
         VALUES (?,?,?,?,?,?)"
      );
      $stmt->bind_param("ssssss",$nombre,$apellido,$usuario,$correo,$pass,$rol);
      $stmt->execute();
    }
    /* EDITAR */
    else {
      $stmt = $conn->prepare(
        "UPDATE usuarios SET nombre=?,apellido=?,usuario=?,correo=?,rol=? WHERE id=?"
      );
      $stmt->bind_param(
        "sssssi",
        $nombre,$apellido,$usuario,$correo,$rol,$_POST['id']
      );
      $stmt->execute();
    }
  }

  header("Location: usuarios_admin.php");
  exit;
}

/* LISTA */
$res = $conn->query("SELECT * FROM usuarios ORDER BY rol DESC, nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/citas_admin.css">
</head>

<body class="bg-light p-4">

<h2 class="mb-3">Usuarios registrados</h2>

<!-- BOTÓN NUEVO -->
<button class="btn btn-success mb-3" onclick="nuevoUsuario()">
➕ Nuevo usuario
</button>

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
  <th>Nombre</th>
  <th>Usuario</th>
  <th>Correo</th>
  <th>Rol</th>
  <th>Acciones</th>
</tr>
</thead>
<tbody>

<?php while ($u = $res->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($u['nombre']." ".$u['apellido']) ?></td>
  <td><?= $u['usuario'] ?></td>
  <td><?= $u['correo'] ?></td>
  <td><?= $u['rol'] ?></td>
  <td>

    <!-- EDITAR -->
    <button class="btn btn-sm btn-warning"
      onclick='editarUsuario(<?= json_encode($u) ?>)'>
      Editar
    </button>

    <!-- ELIMINAR -->
    <?php if ($u['usuario'] !== $_SESSION['usuario']): ?>
    <form method="POST" class="d-inline"
          onsubmit="return confirm('¿Eliminar este usuario?')">
      <input type="hidden" name="accion" value="eliminar">
      <input type="hidden" name="id" value="<?= $u['id'] ?>">
      <input type="hidden" name="usuario" value="<?= $u['usuario'] ?>">
      <button class="btn btn-sm btn-danger">Eliminar</button>
    </form>
    <?php else: ?>
      <span class="text-muted">Tu cuenta</span>
    <?php endif; ?>

  </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

<a href="panel_admin.php" class="btn btn-secondary">Volver</a>

<!-- MODAL -->
<div class="modal fade" id="modalUsuario">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">

<div class="modal-header">
  <h5 class="modal-title" id="tituloModal">Usuario</h5>
  <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
  <input type="hidden" name="accion" value="guardar">
  <input type="hidden" name="id" id="id">

  <input class="form-control mb-2" name="nombre" id="nombre" placeholder="Nombre" required>
  <input class="form-control mb-2" name="apellido" id="apellido" placeholder="Apellido" required>
  <input class="form-control mb-2" name="usuario" id="usuario" placeholder="Usuario" required>
  <input class="form-control mb-2" name="correo" id="correo" placeholder="Correo" required>

  <input type="password" class="form-control mb-2"
         name="password" id="password" placeholder="Contraseña (solo nuevo)">

  <select class="form-select" name="rol" id="rol">
    <option value="usuario">Usuario</option>
    <option value="admin">Admin</option>
  </select>
</div>

<div class="modal-footer">
  <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
  <button class="btn btn-primary">Guardar</button>
</div>

</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
const modal = new bootstrap.Modal(document.getElementById("modalUsuario"));

function nuevoUsuario(){
  document.getElementById("tituloModal").innerText="Nuevo usuario";
  document.querySelector("form").reset();
  document.getElementById("id").value="";
  modal.show();
}

function editarUsuario(u){
  document.getElementById("tituloModal").innerText="Editar usuario";
  id.value=u.id;
  nombre.value=u.nombre;
  apellido.value=u.apellido;
  usuario.value=u.usuario;
  correo.value=u.correo;
  rol.value=u.rol;
  password.value="";
  modal.show();
}
</script>

</body>
</html>
