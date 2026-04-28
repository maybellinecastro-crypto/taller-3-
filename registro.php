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

//capturar datos del formulario
$nombre = $_POST['nombre'];
$email = $_POST['email'];

//insetar datos en bd
$sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";
if ($conexion->query($sql) === TRUE) {
    echo "Registro exitoso";
} else {
    echo "Error: " . $sql . "<br>" . $conexion->error;
}

$conexion->close(); 
