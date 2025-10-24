<?php
// Configuración de la conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "procesos_disciplinarios";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Variable para almacenar los procesos
$procesos = [];
$busqueda_realizada = false;

// Verificar si se envió el formulario
if (isset($_GET['buscar']) && !empty($_GET['celular'])) {
    $busqueda_realizada = true;
    $celular = $_GET['celular'];
    
    $sql = "SELECT * FROM procesos WHERE cel = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $celular);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while($row = $result->fetch_assoc()) {
        $procesos[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Procesos Disciplinarios</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Lato", sans-serif;
        }

        body {
            background-color: rgb(21, 71, 55);
            color: white;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .header h2 {
            font-size: 2.5em;
            margin-bottom: 10px;
            color: white;
        }

        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .search-container {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        form {
            display: flex;
            gap: 15px;
            justify-content: center;
            align-items: center;
        }

        input[type="tel"] {
            padding: 12px 20px;
            font-size: 16px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            width: 300px;
            transition: all 0.3s ease;
        }

        input[type="tel"]:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.5);
            background-color: rgba(255, 255, 255, 0.2);
        }

        input[type="tel"]::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        button {
            padding: 12px 30px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        button:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .results-container {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
            margin-top: 10px;
        }

        th {
            padding: 15px;
            text-align: left;
            background-color: rgba(255, 255, 255, 0.1);
            font-weight: bold;
            color: white;
        }

        td {
            padding: 15px;
            background-color: rgba(255, 255, 255, 0.05);
        }

        tr {
            transition: all 0.3s ease;
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.1);
        }

        th:first-child, td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        th:last-child, td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            font-size: 1.2em;
            color: rgba(255, 255, 255, 0.8);
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            margin-top: 20px;
        }

        .tipo-1 { color: #FFD700; }
        .tipo-2 { color: #FF8C00; }
        .tipo-3 { color: #FF4500; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .results-container {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Sistema de Procesos Disciplinarios</h2>
            <p>Consulta los procesos disciplinarios ingresando tu documento de indentidad</p>
        </div>

        <div class="search-container">
            <form method="GET" action="">
                <input type="tel" name="celular" placeholder="Ingrese su número de identificación: " pattern="[0-9]+" required>
                <button type="submit" name="buscar">Buscar Procesos</button>
            </form>
        </div>

        <?php if ($busqueda_realizada): ?>
            <div class="results-container">
                <?php if (empty($procesos)): ?>
                    <div class="no-results">
                        No se encontraron procesos disciplinarios para el id: <?php echo htmlspecialchars($_GET['celular']); ?>
                    </div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Estudiante</th>
                                <th>Grado</th>
                                <th>Descripción</th>
                                <th>Tipo</th>
                                <th>Docente</th>
                                <th>Estrategia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($procesos as $proceso): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($proceso['fecha']))); ?></td>
                                    <td><?php echo htmlspecialchars($proceso['nombre_estudiante']); ?></td>
                                    <td><?php echo htmlspecialchars($proceso['grado_id']); ?></td>
                                    <td><?php echo htmlspecialchars($proceso['descripcion']); ?></td>
                                    <td class="tipo-<?php echo substr($proceso['tipo_infraccion'], -1); ?>">
                                        <?php echo htmlspecialchars($proceso['tipo_infraccion']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($proceso['nombre_docente']); ?></td>
                                    <td><?php echo htmlspecialchars($proceso['estrategia']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>