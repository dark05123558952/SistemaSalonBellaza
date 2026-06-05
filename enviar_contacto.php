<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre  = trim($_POST["nombre"]);
    $correo  = trim($_POST["correo"]);
    $mensaje = trim($_POST["mensaje"]);

    if($nombre == "" || $correo == "" || $mensaje == ""){
        echo "<script>
        alert('Todos los campos son obligatorios');
        window.location='contacto.html';
        </script>";
        exit;
    }

    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        echo "<script>
        alert('Correo electrónico no válido');
        window.location='contacto.html';
        </script>";
        exit;
    }

    // ===== CONFIG =====
    $destino = "glamournailssalon67@gmail.com";
    $asunto = "Nuevo mensaje desde la web";

    $contenido = "Has recibido un nuevo mensaje:

Nombre: $nombre
Correo: $correo

Mensaje:
$mensaje";

    // IMPORTANTE: correo del dominio
    $headers  = "From: Salon M&G <no-reply@tudominio.com>\r\n";
    $headers .= "Reply-To: $correo\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if(mail($destino, $asunto, $contenido, $headers)){
        echo "<script>
        alert('Mensaje enviado correctamente ✔');
        window.location='contacto.html';
        </script>";
    }else{
        echo "<script>
        alert('No se pudo enviar el mensaje. Contacta al administrador.');
        window.location='contacto.html';
        </script>";
    }

}else{
    header("Location: contacto.html");
}
?>
