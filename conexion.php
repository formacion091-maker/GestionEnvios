<?php
$host = "mysql-mina.alwaysdata.net";
$usuario = "mina";
$password = "clase1234";
$base_datos = "mina_gestionenvios";

// Crear conexión
$conn = new mysqli($host, $usuario, $password, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar charset (importante para tildes)
$conn->set_charset("utf8");
?>