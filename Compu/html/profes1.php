<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "mibase_local";

$conn = new mysqli($servername, $username, $password, $dbname);

if (isset($_POST['registro'])) {
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    
    // Verificar si el email ya existe
    $check = "SELECT correo FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($check);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
header("Location: profes.html?error=credenciales");
    } else {
        // Insertar nuevo usuario
        $sql = "INSERT INTO usuarios (correo, password) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $correo, $password);
        
        if ($stmt->execute()) {
header("Location: profes.html?error=credenciales");
        } else {
header("Location: profes.html?error=credenciales");
        }
    }
}
?>