<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Registro.css">
    <script src="https://kit.fontawesome.com/ab1882c161.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="Contenedor-registro">
        <h2>Registro de Acudiente</h2>
        <form method="post" action="">

            <div class="contenedor-input">
                <span class="icono"><i class="fa-solid fa-user"></i></span>
                <input name="id" type="text" required placeholder="Identificación">
            </div>
            <div class="contenedor-input">
                <span class="icono"><i class="fa-solid fa-user"></i></span>
                <input name="Nombre" type="text" required placeholder="Nombre de usuario">
            </div>

            <div class="contenedor-input">
                <span class="icono"><i class="fa-solid fa-envelope"></i></span>
                <input name="Email" type="email" required placeholder="Email">
            </div>

            <div class="contenedor-input">
                <span class="icono"><i class="fa-solid fa-lock"></i></span>
                <input name="Contrasena" type="password" required placeholder="Contraseña">
            </div>

            <button type="submit" name="register" value="Enviar" class="boton">Registrarme</button>
            <p class="a_account"><a href="../Login/Inicio_Acu.php">¿Ya tienes una cuenta? Inicia sesión aquí</a></p>
        </form>
    </div>

    <section class="lineas">
        <div class="linea1"></div>
        <div class="linea2"></div>
        <div class="linea3"></div>
        <div class="linea4"></div>
    </section>

    <script src="script.js"></script>
</body>

</html>

<?php

include 'conexion.php';

if (isset($_POST["register"])) {
    $Email = $_POST['Email'];
    $Usuario = $_POST['Nombre'];
    $Id = $_POST['id'];
    $Contrasena = $_POST['Contrasena'];

    include('Conexion.php');

    $sql = "INSERT INTO padre_familia VALUES ('$Id','$Usuario','$Email','$Contrasena')";

    $verificar_usuario = mysqli_query($conexion, "SELECT * FROM padre_familia WHERE id='$Id'");

    if (mysqli_num_rows($verificar_usuario) > 0) {
        echo
        '<script>
    alert("Este usuario ya existe, intenta nuevamente");
    window.location="Registro_Acu.php";
    </script>';
        exit();
    }


    $consulta = mysqli_query($conexion, $sql);
    if ($consulta) {
        echo "
    <script>
    alert('Datos registrados correctamente, Bienvenido.');
    window.location='../Login/Inicio_Acu.php';  
    </script>
    ";
    } else {
        echo "Error en la consulta " . mysqli_error($conexion);
    }
}

?>