<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Inicio_Sesion.css">
    <script src="https://kit.fontawesome.com/ab1882c161.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="Contenedor-registro">
    <h2>Inicio de sesión</h2>
    <h3> Padre de familia </h3>
    <form method="post" action="">
        
        <div class="contenedor-input">
            <span class="icono"><i class="fa-solid fa-user"></i></span>
            <input name = "Email" type="text" required placeholder="Correo">
        </div>

        <div class="contenedor-input">
            <span class="icono"><i class="fa-solid fa-lock"></i></span>
            <input name = "Contraseña" type="password" required placeholder="Contraseña">
        </div>

        <button type="submit" name="inicio_sesion" class="boton">Ingresar</button>
        <p class="f_password"><a href="../RecuperacionCuenta/restaurarAcudiente.php">¿Olvidaste tu contraseña?</a></p>


    </div> 
    </form>

    <section class="lineas">
        <div class="linea1"></div>
        <div class="linea2"></div>
        <div class="linea3"></div>
        <div class="linea4"></div>
    </section>


</body>
</html>

<?php


    session_start();
    include 'conexion.php';

    if (isset($_POST["inicio_sesion"])) {
    $Email = $_POST['Email'];
    $Contraseña = $_POST['Contraseña'];
    
    $validar_ingreso = mysqli_query($conexion, "SELECT * FROM padre_familia WHERE Correo='$Email' AND Contrasena='$Contraseña'");
    
    if (mysqli_num_rows($validar_ingreso) > 0) {
      $row = mysqli_fetch_row($validar_ingreso);
        $_SESSION['Email'] = $row[2];
        $_SESSION['Nombre'] = $row[1];
        $_SESSION['id'] = $row[0];
        header("Location: ../Principal_PadreEstu/pD.php");
        exit();  
    } else {
        echo  '<script>
      alert("Este usuario no existe, verifique los datos introducidos");
      header("Location: ../Login/Inicio_Acu.php");
      </script>';
        exit();
    } 
}
    