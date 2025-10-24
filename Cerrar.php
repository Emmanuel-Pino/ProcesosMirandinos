<?php
session_start();
session_destroy();
header("Location: PIA\Pantalla_Inicio\P_inicio.php");

?>