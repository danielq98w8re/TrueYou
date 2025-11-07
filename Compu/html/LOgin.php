<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "mibase_local";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (isset($_POST['login'])) {
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    
    $sql = "SELECT id, correo FROM usuarios WHERE correo = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $correo, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['usuario_id'] = $row['id'];
        $_SESSION['correo'] = $row['correo'];
        header("Location: perfil.php");
        exit();
    } else {
        header("Location: ../profes.html?error=credenciales");
        exit();
    }
}

$conn->close();
?>