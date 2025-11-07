<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Disleytext </title>
   <link rel="stylesheet" href="estilo-inicio.css">
</head>

<body>
<br><br><br>

    <?php
	session_start();
		if (!isset($_SESSION["usuario"])) {
		header("location:inicio-sesion.php");
				}
    ?>


<header>
 <div class="menu container">
        <a href="img/disleytext-removebg-preview.png" class="logo">DisleyText</a>
        <input type="checkbox" id="menu">
        <label for="menu">
        <img src="img/menu-btn.png" class="menu-icono" alt="">
        </label>

        <nav class="navbar">
            <ul>
                <li><a href="informacion.php">Información</a></li>
                <li><a href="pdfs.php">PDFs</a></li>
                 <li><a href="tienda/tienda_dt.php">Tienda</a></li>
                <li><a href="juegos/juegos.php">Juegos</a></li>
                <li><a href="usuario.php">Perfil</a></li>
                
               
               
            </ul>
        </nav>
    </div>

  <div class="header-content container">

    <div class="content">

            <h1>bienvenidos <h1>
          
            
 </div>
        <img src="img/disleytext-removebg-preview.png" alt="" width="600" height="300">
  </div>
</header>


</body>
</html>