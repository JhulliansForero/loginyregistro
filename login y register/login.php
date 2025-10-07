<?php
// Datos de conexión a la base de datos
$host = "localhost";
$user = "root";
$password = "";
$dbname = "login";

// Crear conexión con la base de datos MySQL
$conn = new mysqli($host, $user, $password, $dbname);

// Verificar si la conexión fue exitosa
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener los datos enviados desde el formulario de login
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

// Consulta SQL para buscar el usuario y la contraseña en la base de datos
$query = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND clave = '$clave'";
$result = $conn->query($query);

// Verificar si se encontró un usuario con esas credenciales
if ($result->num_rows > 0) {
    echo "¡Inicio de sesión exitoso!";
} else {
    echo "Usuario o contraseña incorrectos.";
}

// Cerrar la conexión con la base de datos
$conn->close();
?>