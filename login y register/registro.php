<?php
// Datos de conexión a la base de datos
$host = "localhost";
$user = "root";
$password = ""; // Por defecto en XAMPP, el usuario root no tiene contraseña
$dbname = "login";

// Conectar a MySQL
$conn = new mysqli($host, $user, $password, $dbname);

// Verificar si la conexión fue exitosa
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener los datos enviados desde el formulario de registro
$usuario = $_POST['usuario'];
$email = $_POST['correo'];
$clave = $_POST['clave'];

// Consulta SQL para insertar el nuevo usuario en la base de datos
$query = "INSERT INTO usuarios (usuario, correo, clave) VALUES ('$usuario', '$email', '$clave')";
$result = $conn->query($query);

// Verificar si el registro fue exitoso
if ($result) {
    echo "Registro exitoso.";
} else {
    echo "Error al registrar.";
}

// Cerrar la conexión con la base de datos
$conn->close();
?>