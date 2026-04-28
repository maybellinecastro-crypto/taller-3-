<?php
// datos de servidor
$servidor ="localhost";
$usuario = "root";
$password = ""; 
$bd = "sistema_registro";

// crear conexion 
$conexion = new mysqli($servidor, $usuario, $password, $bd);

//vericar conexion 
if ($conexion->connect_error) {
    die("Conexion fallida: " . $conexion->connect_error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuarios</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>  
    <h2>Lista de usuarios registrados</h2>
    <?php
    if ($resultado -> num_rows > 0) {
        echo "
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
            </tr>
        ";
        while($fila = $resultado->fetch_assoc()) {
            echo "
            <tr>
                <td>" . $fila["id"] . "</td>
                <td>" . $fila["nombre"] . "</td>
                <td>" . $fila["email"] . "</td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "No hay usuarios registrados.";
    }
    $conexion->close();
    ?>
    <br>
    <a href="registro.php">Registrar nuevo usuario</a>
</body> 
</html>
