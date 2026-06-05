<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header("Location: login.html");
  exit;
}
$nombre = $_SESSION['nombre'];
$correo = $_SESSION['correo'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agendar cita | Salón de Belleza</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="./css/styles.css">
</head>

<body>
<div class="page-container">
<main class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="section-title">Agendar cita</h2>

  <div class="text-end header-user">
    <small>Bienvenido, <strong><?= htmlspecialchars($nombre) ?></strong></small>

    <a href="mis_citas.php" class="btn btn-mis-citas btn-sm">
      Ver mis citas
    </a>

    <a href="login.html" class="btn btn-cerrar btn-sm">
      Cerrar sesión
    </a>
  </div>
</div>

<form id="formCita" class="mx-auto form-cita-container" style="max-width:600px">

<div class="fila-doble">
  <div>
    <label>Nombre</label>
    <input class="form-control" value="<?= htmlspecialchars($nombre) ?>" readonly>
  </div>

  <div>
    <label>Correo</label>
    <input class="form-control" value="<?= htmlspecialchars($correo) ?>" readonly>
  </div>
</div>


<h5 class="mb-2">Servicios</h5>

<!-- ================= MANICURA ================= -->
<div class="form-check">
  <input class="form-check-input servicio" type="checkbox" data-box="manicuraBox">
  <label class="form-check-label fw-bold">Manicura</label>
</div>

<div id="manicuraBox" class="subservicios d-none border rounded p-3 mb-3">

<label class="d-block">
  <input type="radio" name="manicura_sub" class="sub" data-target="esmalteBox">
  Esmaltado semipermanente
</label>

<label class="d-block">
  <input type="radio" name="manicura_sub" class="sub" data-target="esculturaBox">
  Uñas esculpidas
</label>

<label class="d-block">
  <input type="radio" name="manicura_sub" class="sub" data-target="kappingBox">
  Kapping
</label>

<!-- ===== ESMALTADO ===== -->
<div id="esmalteBox" class="mini-box d-none mt-2 ms-3">
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1500"> Colores lisos ($1500)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1600"> Francesa ($1600)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1700"> Decoración nivel 1 ($1700)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1800"> Decoración nivel 2 ($1800)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1900"> Decoración nivel 3 ($1900)</label>

  <hr>
  <label class="fw-semibold">Extras</label>
  <label class="d-block ms-3">
    <input type="checkbox" class="extra" data-precio="100">
    Glitter / Piedras ($100)
  </label>
</div>

<!-- ===== UÑAS ESCULPIDAS ===== -->
<div id="esculturaBox" class="mini-box d-none mt-2 ms-3">
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="2600"> Largo 1 ($2600)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="2700"> Largo 2 ($2700)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="2800"> Largo 3 ($2800)</label>
</div>

<!-- ===== KAPPING ===== -->
<div id="kappingBox" class="mini-box d-none mt-2 ms-3">
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1500"> Kapping completo ($1500)</label><br>
  <label><input type="radio" name="manicura_mini" class="mini" data-precio="1300"> Retoque ($1300)</label>
</div>

</div>

<!-- ================= PEDICURA ================= -->
<div class="form-check mt-3">
  <input class="form-check-input servicio" type="checkbox" data-box="pedicuraBox">
  <label class="form-check-label fw-bold">Pedicura</label>
</div>

<div id="pedicuraBox" class="subservicios d-none border rounded p-3 mb-3">

  <!-- SUBSERVICIOS -->
  <label class="d-block">
    <input type="radio" name="pedicura_sub" class="sub" data-target="ped_esculpidaBox">
    Pedicura esculpida
  </label>

  <label class="d-block">
    <input type="radio" name="pedicura_sub" class="sub" data-target="ped_esmalteBox">
    Pedicura con esmalte
  </label>

  <label class="d-block">
    <input type="radio" name="pedicura_sub" class="sub" data-target="ped_reconstruccionBox">
    Reconstrucción
  </label>

  <!-- ===== PEDICURA ESCULPIDA ===== -->
  <div id="ped_esculpidaBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="pedicura_mini" class="mini" data-precio="450">
      Tratamiento completo ($450)
    </label><br>

    <label>
      <input type="radio" name="pedicura_mini" class="mini" data-precio="500">
      Con esmaltado ($500)
    </label>
  </div>

  <!-- ===== PEDICURA CON ESMALTE ===== -->
  <div id="ped_esmalteBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="pedicura_mini" class="mini" data-precio="300">
      Esmalte tradicional ($300)
    </label><br>

    <label>
      <input type="radio" name="pedicura_mini" class="mini" data-precio="380">
      Esmalte semipermanente ($380)
    </label>
  </div>

  <!-- ===== RECONSTRUCCIÓN ===== -->
  <div id="ped_reconstruccionBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="pedicura_mini" class="mini" data-precio="150">
      Uña dañada ($150)
    </label><br>

    <label>
      <input type="radio" name="pedicura_mini" class="mini" data-precio="600">
      Reconstrucción completa ($600)
    </label>
  </div>

</div>

<!-- ================= PELUQUERÍA ================= -->
<div class="form-check mt-3">
  <input class="form-check-input servicio" type="checkbox" data-box="peluqueriaBox">
  <label class="form-check-label fw-bold">Peluquería</label>
</div>

<div id="peluqueriaBox" class="subservicios d-none border rounded p-3 mb-3">

  <!-- SUBSERVICIOS -->
  <label class="d-block">
    <input type="radio" name="peluqueria_sub" class="sub" data-target="pel_corteBox">
    Corte de cabello
  </label>

  <label class="d-block">
    <input type="radio" name="peluqueria_sub" class="sub" data-target="pel_peinadoBox">
    Peinados
  </label>

  <label class="d-block">
    <input type="radio" name="peluqueria_sub" class="sub" data-target="pel_colorBox">
    Coloración
  </label>

  <!-- ===== CORTE DE CABELLO ===== -->
  <div id="pel_corteBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="250">
      Dama ($250)
    </label><br>

    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="150">
      Niña ($150)
    </label>
  </div>

  <!-- ===== PEINADOS ===== -->
  <div id="pel_peinadoBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="300">
      Peinado sencillo ($300)
    </label><br>

    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="450">
      Peinado elaborado ($450)
    </label><br>

    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="600">
      Evento especial ($600)
    </label>
  </div>

  <!-- ===== COLORACIÓN ===== -->
  <div id="pel_colorBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="800">
      Tinte completo ($800)
    </label><br>

    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="1000">
      Mechas / luces ($1000)
    </label><br>

    <label>
      <input type="radio" name="peluqueria_mini" class="mini" data-precio="1400">
      Balayage ($1400)
    </label>

    <hr>
    <label class="fw-semibold">Extras</label>
    <label class="d-block ms-3">
      <input type="checkbox" class="extra" data-precio="200">
      Tratamiento hidratante ($200)
    </label>
  </div>

</div>

<!-- ================= CEJAS Y PESTAÑAS ================= -->
<div class="form-check mt-3">
  <input class="form-check-input servicio" type="checkbox" data-box="cejasBox">
  <label class="form-check-label fw-bold">Cejas y pestañas</label>
</div>

<div id="cejasBox" class="subservicios d-none border rounded p-3 mb-3">

  <!-- SUBSERVICIOS -->
  <label class="d-block">
    <input type="radio" name="cejas_sub" class="sub" data-target="cejas_disenoBox">
    Diseño de cejas
  </label>

  <label class="d-block">
    <input type="radio" name="cejas_sub" class="sub" data-target="cejas_liftingBox">
    Lifting de pestañas
  </label>

  <label class="d-block">
    <input type="radio" name="cejas_sub" class="sub" data-target="cejas_extensionBox">
    Extensiones de pestañas
  </label>

  <!-- ===== DISEÑO DE CEJAS ===== -->
  <div id="cejas_disenoBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="120">
      Perfilado con cera ($120)
    </label><br>

    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="100">
      Perfilado con pinza ($100)
    </label><br>

    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="180">
      Diseño + tinte ($180)
    </label>
  </div>

  <!-- ===== LIFTING DE PESTAÑAS ===== -->
  <div id="cejas_liftingBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="350">
      Lifting natural ($350)
    </label><br>

    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="420">
      Lifting + tinte ($420)
    </label>
  </div>

  <!-- ===== EXTENSIONES DE PESTAÑAS ===== -->
  <div id="cejas_extensionBox" class="mini-box d-none mt-2 ms-3">
    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="600">
      Efecto natural ($600)
    </label><br>

    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="850">
      Volumen ruso ($850)
    </label><br>

    <label>
      <input type="radio" name="cejas_mini" class="mini" data-precio="1000">
      Mega volumen ($1000)
    </label>

    <hr>
    <label class="fw-semibold">Extras</label>
    <label class="d-block ms-3">
      <input type="checkbox" class="extra" data-precio="300">
      Retoque ($300)
    </label>
  </div>

</div>

<!-- ===== TOTAL SOLO ===== -->
<div class="fila-doble">
  <div>
    <label>Total a pagar</label>
    <input id="total" class="form-control" readonly>
  </div>
</div>

<!-- ===== FECHA + HORARIO ===== -->
<div class="fila-doble">
  <div>
    <label>Fecha</label>
    <input type="date" id="fecha" class="form-control" required>
  </div>

  <div>
    <label>Horario</label>
    <select id="horario" class="form-select" required></select>
  </div>
</div>


<div class="d-flex gap-3 mt-3">
  <button class="btn btn-success w-100">Solicitar cita</button>
  <button type="reset" class="btn btn-outline-secondary w-100">Cancelar</button>
</div>

</form>
</main>
</div>

<script>
/* MOSTRAR SERVICIOS */
document.querySelectorAll(".servicio").forEach(chk=>{
  chk.addEventListener("change",()=>{
    const box = document.getElementById(chk.dataset.box);
    box.classList.toggle("d-none", !chk.checked);
    if(!chk.checked){
      box.querySelectorAll("input").forEach(i=>i.checked=false);
      calcularTotal();
    }
  });
});

/* SUBSERVICIO */
document.querySelectorAll(".sub").forEach(r=>{
  r.addEventListener("change",()=>{
    const box = r.closest(".subservicios");
    box.querySelectorAll(".mini-box").forEach(b=>b.classList.add("d-none"));
    box.querySelectorAll(".mini,.extra").forEach(i=>i.checked=false);
    document.getElementById(r.dataset.target).classList.remove("d-none");
    calcularTotal();
  });
});

/* ================= TOTAL ================= */
function calcularTotal(){
  let total=0;
  document.querySelectorAll(".mini:checked,.extra:checked").forEach(i=>{
    total+=parseInt(i.dataset.precio);
  });
  document.getElementById("total").value="$"+total;
}
document.addEventListener("change",e=>{
  if(e.target.matches(".mini,.extra")) calcularTotal();
});

/* ================= FECHA Y HORARIO (CORREGIDO FINAL) ================= */

const fecha = document.getElementById("fecha");
const horario = document.getElementById("horario");

// 🔒 Bloquear fechas pasadas
const hoy = new Date();
hoy.setHours(0,0,0,0);
fecha.min = hoy.toISOString().split("T")[0];

// Estado inicial
horario.disabled = true;
horario.innerHTML = '<option value="" disabled selected>Seleccione un horario</option>';

fecha.addEventListener("change", ()=>{
  const dia = new Date(fecha.value + "T00:00").getDay();

  horario.disabled = false;
  horario.innerHTML = '<option value="" disabled selected>Seleccione un horario</option>';

  let horas = [];

  // Lunes a Viernes
  if(dia >= 1 && dia <= 5){
    horas = [
      "8:00 am","9:00 am","10:00 am","11:00 am","12:00 pm",
      "3:00 pm","4:00 pm","5:00 pm","6:00 pm","7:00 pm","8:00 pm"
    ];
  }

  // Sábado
  else if(dia === 6){
    horas = [
      "9:00 am","10:00 am","11:00 am","12:00 pm",
      "3:00 pm","4:00 pm","5:00 pm","6:00 pm","7:00 pm"
    ];
  }

  // Domingo (CORREGIDO)
  else if(dia === 0){
    horas = [
      "9:00 am","10:00 am","11:00 am","12:00 pm"
    ];
  }

  horas.forEach(h=>{
    const opt = document.createElement("option");
    opt.value = h;
    opt.textContent = h;
    horario.appendChild(opt);
  });
});

/* ================= ENVIAR CITA ================= */

document.getElementById("formCita").addEventListener("submit", e => {
  e.preventDefault();

  const fecha   = document.getElementById("fecha").value;
  const horario = document.getElementById("horario").value;
  const total   = document.getElementById("total").value;

  if (!fecha || !horario) {
    alert("Selecciona fecha y horario");
    return;
  }

  let servicios = [];
  let error = false;

  document.querySelectorAll(".servicio:checked").forEach(serv => {
    const nombreServicio = serv.nextElementSibling.innerText;
    const box = document.getElementById(serv.dataset.box);

    const sub  = box.querySelector(".sub:checked");
    const mini = box.querySelector(".mini:checked");

    // 🔴 VALIDACIONES CLAVE
    if (!sub) {
      alert(`Selecciona un subservicio para ${nombreServicio}`);
      error = true;
      return;
    }

    if (!mini) {
      alert(`Selecciona un tipo específico para ${nombreServicio}`);
      error = true;
      return;
    }

    const detalleSub  = sub.parentElement.innerText.trim();
    const detalleMini = mini.parentElement.innerText.trim();

    servicios.push(`${nombreServicio}: ${detalleSub} - ${detalleMini}`);
  });

  if (error) return;

  if (servicios.length === 0) {
    alert("Selecciona al menos un servicio completo");
    return;
  }

  fetch("guardar_cita.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({
      servicios: servicios.join(" | "),
      fecha: fecha,
      horario: horario,
      total: total
    })
  })
  .then(res => res.text())
  .then(res => {
    if (res === "ok") {
      alert("✅ Cita registrada correctamente");
      window.location.href = "mis_citas.php";
    } else {
      alert("❌ Error al guardar la cita");
    }
  });
});


</script>

</body>
</html>