<?php

// DATOS DEL FORMULARIO
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$servicio = $_POST['servicio'];
$direccion = $_POST['direccion'];
$mensaje = $_POST['mensaje'];

// CORREO DESTINO (TU EMAIL)
$destino = "Hnoszd@gmail.com";

// ASUNTO
$asunto = "Nueva solicitud desde la web";

// CONTENIDO DEL MENSAJE
$contenido = "
Nombre: $nombre
Teléfono: $telefono
Correo: $correo
Servicio: $servicio
Dirección: $direccion

Mensaje:
$mensaje
";

// CABECERAS
$headers = "From: $correo";

// ENVIAR CORREO
if(mail($destino, $asunto, $contenido, $headers)){
    echo "Mensaje enviado correctamente";
} else {
    echo "Error al enviar el mensaje";
}

?>