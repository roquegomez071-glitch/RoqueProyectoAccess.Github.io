<html lang="es">
    <head>
        <title>Inicio de sesion</title>
        <meta Charset="UTF-8">
        <meta name="viewport" content="whidth=device-width,user-scalable=no, initial-scale=1, maximum-scale=1, minimun-scale=1">
        <link rel="stylesheet" href="css/estilolog.css">
       
    </head>    
    <body>
		<header>
		<a href="index1.php">Disley text</a>
		</header>
   	<form action="login/validarlog.php" method="post">
		<h2>Ingrese a su cuenta</h2>
       	Ingrese su usuario
		<input type="text" placeholder="usuario" name="usuario"> <br>
		Ingrese su contraseña 
		<input type="password" placeholder="********" name="clave">
		<br>
		<input type="submit" value="ingresar">
        <br>
		<p><a href="registro.php">¿No tenés una cuenta? Registrate aquí</a></p>
		</tr>
	</form>
    </body>
</html>