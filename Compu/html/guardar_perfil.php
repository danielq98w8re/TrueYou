<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: profes.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Conexión
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mibase_local";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Datos del formulario
$nombre = $_POST['nombre'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$hora_inicio = $_POST['hora_inicio'] ?? '';
$hora_fin = $_POST['hora_fin'] ?? '';
$dias_disponibles = isset($_POST['dias']) ? json_encode($_POST['dias']) : "[]";

// Manejo de la foto
$foto_perfil = "";
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $carpeta = "uploads/";
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }
    $rutaArchivo = $carpeta . uniqid() . "_" . basename($_FILES["foto"]["name"]);
    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaArchivo)) {
        $foto_perfil = $rutaArchivo;
    }
}

// Revisar si ya existe un perfil
$sql_check = "SELECT id FROM perfiles WHERE usuario_id = ?";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // UPDATE
    if ($foto_perfil != "") {
        $sql = "UPDATE perfiles SET nombre=?, descripcion=?, foto_perfil=?, hora_inicio=?, hora_fin=?, dias_disponibles=? WHERE usuario_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $nombre, $descripcion, $foto_perfil, $hora_inicio, $hora_fin, $dias_disponibles, $usuario_id);
    } else {
        $sql = "UPDATE perfiles SET nombre=?, descripcion=?, hora_inicio=?, hora_fin=?, dias_disponibles=? WHERE usuario_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $nombre, $descripcion, $hora_inicio, $hora_fin, $dias_disponibles, $usuario_id);
    }
} else {
    // INSERT
    $sql = "INSERT INTO perfiles (usuario_id, nombre, descripcion, foto_perfil, hora_inicio, hora_fin, dias_disponibles) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssss", $usuario_id, $nombre, $descripcion, $foto_perfil, $hora_inicio, $hora_fin, $dias_disponibles);
}

if ($stmt->execute()) {
    header("Location: TuHorario.php?msg=ok");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
