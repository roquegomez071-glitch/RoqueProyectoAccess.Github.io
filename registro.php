<?php
$nombre="";
$apellido="";
$fecha="";
$mail="";
$error="";
if(isset($_REQUEST["existe"])){
	$nombre=$_REQUEST["nombre"];
	$apellido=$_REQUEST["apellido"];
	$fecha=$_REQUEST["fecha"];
	$mail=$_REQUEST["mail"];
	
	$error="<h1>Ya existe el usuario, ingrese uno distinto</h1>";
}
?>
<html>
	<head>
	<title>Registrarse </title>
	<link rel="stylesheet" href="css/estiloregi.css">
	<link rel= "icon" href ="icono.jpg">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximun-scale=1; minimum-scale=1">
	</head>
	
	<body>
		<header>
			<a href="index1.php">Disley text</a>
		</header>

		<div class="container">
        <h1>REGISTRO</h1>
		<center>
		<form action="registrar.php" method="post" class="form-register">
            <h2 class="form__titulo">Crea una cuenta</h2>
           	Nombre
			<i class="fas fa-user"></i>
			<input type="text" maxlength="50" placeholder=" Nombre"  name="nombre" value="<?php echo $nombre?>" required>
			<br>
			Apellido
			<input type="text" maxlength="50" placeholder=" Apellido"  name="apellido" value="<?php echo $apellido?>" required> 
			<br>
			Fecha de Nacimiento
			<input type="date"  name="fecha"  value="<?php echo $fecha?>" required>
			<br>
			Mail
			<input type="email" maxlength="50" placeholder=" Ejemplo@gmail.com"  name="mail" value="<?php echo $mail?>" required> 
			<br>
			Usuario
			<input type="text" maxlength="50" placeholder=" Usuario"  name="usuario" required> 
			<br>
			Contraseña
			<input type="password" maxlength="50" placeholder=" **********"  name="clave" required>
			<?php echo $error
			?>
			<br>
			<input type="submit" name ="reg" value="Registrar">
			<p>¿Ya tienes una cuenta?<a href="inicio-sesion.php">Ingresa aquí</a></p>

        	</form>
		</center> 
	</div>
</body>
</html>