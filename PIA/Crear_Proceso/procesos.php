<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estillo.css">
    <title>PROCESOS</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Encabezado -->
    <h1>FORMATO DEBIDO PROCESO DISCIPLINARIO A ESTUDIANTES</h1>

    <!-- FORMULARIO O PARTE DEL RELLENO DE PROCESOS -->
    <form action="procesos.php" method="post">
        <div class="forms-groups">
            <label for=""><b>Fecha</b></label>
            <input type="date" name="fecha" id="fecha" placeholder="Fecha del día de hoy" required>
        </div>
        <br>
        <div class="forms-groups">
            <label for=""><b>Grado</b></label>
            <ul class="menu-vertical">
                <li><input type="checkbox" name="grado[]" value="1" id="sexto">6°</li>
                <li><input type="checkbox" name="grado[]" value="2" id="septimo">7°</li>
                <li><input type="checkbox" name="grado[]" value="3" id="octavo">8°</li>
                <li><input type="checkbox" name="grado[]" value="4" id="noveno">9°</li>
                <li><input type="checkbox" name="grado[]" value="5" id="decimo">10°</li>
                <li><input type="checkbox" name="grado[]" value="6" id="once">11°</li>
            </ul>
        </div>
        <br>
        <div class="forms-groups">
            <label for=""><b>Nombre y apellidos del estudiante</b></label>
            <input type="text" name="nameA-label" id="nameA" required>
</div>
        <div class="forms-groups">
            <label for=""><b>Numero de identificacion</b></label>
            <input type="text" name="cel-label" id="cel" placeholder="" required>
        </div>
        <div class="forms-groups">
            <label for=""><b>Describa lo sucedido (los hechos, con fecha, lugar de acontecimiento)</b></label>
            <textarea name="descrip-label" id="descripcion" required></textarea>
        </div>
        <div class="forms-groups">
            <p><b>Formulación de cargos: Señale con exactitud las normas del Manual de Convivencia que han sido infringidas, identifique la situación acorde a lo estipulado en dicho manual (tipo I, II o III):</b></p>
            <ul class="menu-vertical">
                <li><input type="checkbox" name="tipo[]" value="1" id="tipoUno">Tipo I</li>
                <li><input type="checkbox" name="tipo[]" value="2" id="tipoDos">Tipo II</li>
                <li><input type="checkbox" name="tipo[]" value="3" id="tipoTres">Tipo III</li>
            </ul>
            <br>
        </div>
        <div class="forms-groups">
            <p><b>Notificación al estudiante del inicio del proceso disciplinario (infórmele los motivos)</b></p>
            <input type="text" name="noti-label" id="noti" required>
        </div>
        <div class="forms-groups">
            <label for=""><b>Nombre del Docente</b></label>
            <input type="text" name="nombreP-label" id="nombreP" placeholder="" required>
        </div>
        <div class="forms-groups">
            <p><b>Versión libre: (El estudiante expondrá su versión de lo sucedido)</b></p>
            <textarea name="version-label" id="version" placeholder="" required></textarea>
        </div>
        <div class="forms-groups">
            <label for="">Testigos que presenciaron la situación (nombre y grupos)</label>
            <input type="text" name="testigos-label" id="testigos">
        </div>
        <div class="forms-groups">
            <label for="">Estrategia de formación pedagógica desarrollada por la situación</label>
            <input type="text" name="estrategia-label" id="estrategia">
        </div>
        <div class="boton">
            <button type="submit" class="ov-btn-slide-bottom">Enviar</button>
        </div>
    </form>
</body>
</html>

<?php
include('Conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fecha = $_POST['fecha'];
    $grados = $_POST['grado'] ?? [];
    $nombre_estudiante = $_POST['nameA-label'];
    $id = $_POST['identificacion'];
    $cel = $_POST['cel-label'];
    $descripcion = $_POST['descrip-label'];
    $tipos = $_POST['tipo'] ?? [];
    $notificacion = $_POST['noti-label'];
    $nombre_docente = $_POST['nombreP-label'];
    $version_estudiante = $_POST['version-label'];
    $testigos = $_POST['testigos-label'];
    $estrategia = $_POST['estrategia-label'];

    // Conectar a la base de datos
    $conexion = mysqli_connect("localhost", "root", "", "procesos_disciplinarios");

    // Verificar la conexión
    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    // Obtener el grado_id, tomando el primer grado seleccionado
    $grado_id = !empty($grados) ? (int)$grados[0] : null;
    $tipo_infraccion = !empty($tipos) ? implode(", ", $tipos) : null;

    // Validar que se hayan enviado los datos necesarios
    if (empty($fecha) || empty($grado_id) || empty($nombre_estudiante) || empty($descripcion) || empty($nombre_docente) || empty($version_estudiante)) {
        die("Error: Todos los campos obligatorios deben estar completos.");
    }

    // Insertar los datos
    $sql = "INSERT INTO procesos (fecha, grado_id, nombre_estudiante, cel, descripcion, tipo_infraccion, notificacion, nombre_docente, version_estudiante, testigos, estrategia)
            VALUES ('$fecha', $grado_id, '$nombre_estudiante', '$cel', '$descripcion', '$tipo_infraccion', '$notificacion', '$nombre_docente', '$version_estudiante', '$testigos', '$estrategia')";

    if (mysqli_query($conexion, $sql)) {
        echo "
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito!',
                    text: 'Proceso disciplinario guardado con éxito',
                    showConfirmButton: true
                }).then(function() {
                    window.location.href = '../Principal_Docente/pagprincipal.php';
                });
            </script>
        ";
    } else {
        echo "
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'No se pudo guardar el proceso, intente nuevamente'
                });
            </script>
        ";
    }

    // Cerrar conexión
    mysqli_close($conexion);
}
?>
