<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/estiloperfil.css">
</head>
<body>
    <header>
        <a href="inicio.php" >Perfil</a>
    </header>

    <div class="container">
        <?php 
        session_start();
		if (!isset($_SESSION["usuario"])) {
		header("location:inicio-sesion.php");
				}
  
echo "nombre: ".$_SESSION["usuario"]."";

echo "<h3><a href='cerrar_sesion.php'><i class='fas fa-door-open'></i>Cerrar sesión</a></h3>";
        ?>
    </div>
    
</body>
</html>