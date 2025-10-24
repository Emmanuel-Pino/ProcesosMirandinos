<?php
$conexion = mysqli_connect("localhost", "root", "", "procesos_disciplinarios");
if (mysqli_connect_errno()){
	throw new RuntimeException("Mysqli connection error: ".mysqli_connect_error());
}else{
echo '';
}
?>
