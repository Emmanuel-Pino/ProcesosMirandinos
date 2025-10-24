<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="icon" href="img/logoproyecto.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    $showPassword = false;
    $conexion = mysqli_connect("localhost", "root", "", "procesos_disciplinarios");

    if (isset($_POST['recuperacion_contrasena'])) {
        $correo = mysqli_real_escape_string($conexion, $_POST['correo']);
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);

        // Validación de credenciales
        $sql = "SELECT * FROM padre_familia WHERE correo= '$correo' AND nombre = '$nombre'";
        
        $consulta = mysqli_query($conexion, $sql);

        if ($consulta && mysqli_num_rows($consulta) == 1) {
            $showPassword = true;
        }
    }
    ?>
    <link rel="stylesheet" href="./css/styless.css">
    <title>Recuperar Contraseña</title>
</head>

<body background="img/fondo.jpg" style="background-size:cover; background-repeat:no-repeat; background-position:center; background-attachment:fixed;">
    <form action="restaurarAcudiente.php" method="POST" autocomplete="off">
        <section class="form-register">
            <?php if (!$showPassword) { ?>
                <nav class="navbar navbar-light">
                    <div class="container-fluid">
                        <a class="navbar-brand regresar" href="../Pantalla_Inicio/P_inicio.php">
                            REGRESAR
                        </a>
                    </div>
                </nav>
                <section class="container">
                    <div class="form-container">
                        <center>
                            <h4 class="titulo">Restaurar Contraseña</h4>
                            <hr><br>
                        </center>
                        <center>
                            <h4 class="subtitulo">Introduce tus datos para restarurar la contraseña</h4>
                        </center>
                        <input class="controls" type="text" name="nombre" id="nombre" placeholder="Ingrese su Nombre" required>
                        <input class="controls" type="email" name="correo" id="correo" placeholder="Ingrese su Correo Electrónico" required>
                        <input class="botonsreg" type="submit" value="ENVIAR" name="recuperacion_contrasena">
                    </div>
                </section>
            <?php } ?>

            <?php
            if (isset($_POST['recuperacion_contrasena']) && $showPassword) {
            ?>
                <nav class="navbar navbar-dark"></nav>
                <div class="ya">
                    <input class="controls" type="hidden" name="nombre" value="<?php echo htmlspecialchars($_POST['nombre']); ?>">
                    <input class="controls" type="password" name="newPassword" placeholder="Nueva Contraseña" required>
                    <input class="botonsreg" type="submit" value="Aceptar" name="aceptar">
                </div>
            <?php
            } else if (isset($_POST['recuperacion_contrasena']) && !$showPassword) {
                echo "
                    <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!!...',
                        text: 'Credenciales Incorrectas, intente de nuevo',
                    })
                    </script>
                ";
            }
            ?>
        </section>
    </form>

    <?php
    // Procesamos el cambio de contraseña
    if (isset($_POST['aceptar'])) {
        $newPassword = $_POST['newPassword'];
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);

        // Actualizamos la contraseña sin cifrar
        $query = "UPDATE padre_familia SET contrasena = '$newPassword' WHERE nombre = '$nombre'";

        $consulta1 = mysqli_query($conexion, $query);
        if ($consulta1) {
            echo "
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Éxito!',
                        text: 'Contraseña Actualizada Correctamente',
                        showConfirmButton: true
                    }).then(function() {
                        window.location.href='../Login/Inicio_Acu.php';
                    });
                </script>
            ";
        } else {
            echo "
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!!...',
                        text: 'No se pudo cambiar la contraseña, intente nuevamente',
                    })
                </script>
            ";
        }
    }
    ?>

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>

</html>
