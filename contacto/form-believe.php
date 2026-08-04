<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Formulario</title>
</head>
<body>
	
<?php

 $nombre = $_POST["nombre"];

 $correo = $_POST["correo"];

 $telefono = $_POST["telefono"];

 $contenido = $_POST["contenido"];

 $para = "frank.ricardo.vargas@gmail.com ";
 $asunto = "Mensaje de Página Web Believe de $nombre";
 
 $mensaje = "

 Mensaje de Página Web Believe

 Nombre del Cliente: ".$nombre."
 Correo: ".$correo."
 Telefono: ".$telefono."
 Mensaje: ".$contenido."
 ";

 mail($para,$asunto,utf8_decode($mensaje));

 echo "<script>alert('Formulario enviado'); location.href='gracias.html'</script>";
 
?>

</body>
</html>