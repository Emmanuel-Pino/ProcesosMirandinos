<?php
    session_start();
    include '../Login/Conexion.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PaginaPrincipal</title>
    <link rel="stylesheet" href="pagprincipal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="x">
        <section class="total">
            <section class="Miranda">
                <div class="escudo">
                    <a href="../Registro/Registro_Acu.php">
                    <img src="Miranda.png" alt="">
                    </a>
                </div>
                <div>
                    <h1>
                        INSTITUCIÓN EDUCATIVA
                    </h1>

                    <h1 class="F2">
                        FRANCISCO MIRANDA
                    </h1>
                </div>
                <div>
                    <h1 class="M">
                        Medellín
                    </h1>
                </div>
                <div>
                    <hr>
                </div>
                <div class="excelencia">
                    <h2>"La excelencia nuestra meta valores el camino"</h2>
                </div>
                <header>
                    <button id="menu-toggle" class="menu-toggle">Menú</button>
                </header>
    
                <nav id="offcanvas-menu" class="offcanvas-menu">
                    <ul>
                        <li><a class ="Perfil" href="#"> <?php echo $_SESSION['Nombre']  ?></a></li>
                        <li><a href="MANUALDECONVIVENCIA2024.pdf" download="MANUALDECONVIVENCIA2024">Manual de Convivencia</a></li>
                        <li><a href="#myDropdown">Contactanos</a></li>
                        <li><a href="../../Cerrar.php">Cerrar Sesión</a></li>
                    </ul>
                </nav>
                <script src="script.js"></script>
    
            </section>


           


            <!--otra seccion-->





            <section class="di">
                <section class="contenedor-flex">
                    <section class="Bienvenidos">
                        <h1 class="B">
                            ProcesosMirandinos
                        </h1>
                                <li id="slide2">
                                    <div class="kk">
                                        
                                    <h4 class="LetraProceso">DISEÑA TU PROCESO</h4>
                                    <a href="../Crear_Proceso/procesos.php">
                                        <img class="Diseña" src="Diseña nuevo.png" alt="">
                                        </a>
                                    </div>
                                </li>
                               

                        <div class="Bien">
                            <h1>
                                "TE DAMOS LA BIENVENIDA A LA PÁGINA DE PROCESOS DISCIPLINARIOS DE LA INSTITUCIÓN"
                            </h1>
                        </div>
                    </section>

                    <section class="ubicacion">
                        <h3>UBICACIÓN</h3>
                        <iframe class="iframe"
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15863.685968976102!2d-75.5636045!3d6.2740533!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e4428dca093cce3%3A0x138fcb164d6053be!2sI.E.%20Francisco%20Miranda!5e0!3m2!1ses-419!2sco!4v1722132432274!5m2!1ses-419!2sco"
                            width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </section>
                </section>
            </section>




            </form>

    </div>
    </div>

    <!--FOOTER-->

        <div class="dropdown-content" id="myDropdown">
            <a href="#">Dirección: Carrera 51C No. 79 - 56 Barrio Miranda</a>
            <a href="#">Medellín, Antioquia - Colombia</a>
            <a href="#">Horario de Atención: Lunes a Viernes 08:00 a.m. - 04:00 p.m. Horario continuo. </a>
            <a href="#">Teléfono: +57(604) 233 58 08</a>
            <a href="#">Correo Electrónico: secretaria@franciscomiranda.edu.co</a>

        </div>
        

    <script src="scripts.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>