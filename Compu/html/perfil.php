<?php
session_start();

// Verificar si hay sesión activa
if (!isset($_SESSION['usuario_id'])) {
    header("Location: profes.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$correo = $_SESSION['correo'];

// Conectar a base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mibase_local";

$conn = new mysqli($servername, $username, $password, $dbname);

// Obtener información del perfil
$sql = "SELECT nombre, descripcion, foto_perfil FROM perfiles WHERE usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$perfil = $result->fetch_assoc();

$nombre_usuario = $perfil['nombre'] ?? 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bienvenido | Tu espacio emocional</title>
  <link rel="stylesheet" href="../general.css" /> 
  <link rel="stylesheet" href="./style.css" />
  <style>
    /* Tarjeta de bienvenida */
    .user-welcome {
      background: #ffffff;
      color: #333;
      padding: 20px;
      border-radius: 14px;
      margin: 24px 0;
      text-align: center;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      border: 1px solid rgba(171,62,214,0.15);
    }

    /* Títulos grandes en morado */
    .hero h1 { color: #ab3ed6; font-size: 2.2rem; margin-bottom: 8px; }
    .user-welcome h2 { color: #ab3ed6; margin: 0 0 10px 0; }

    /* Línea de bienvenida con nombre */
    .welcome-line { color: #ab3ed6; font-size: 1.25rem; font-weight: 600; margin: 8px 0 20px; }

    .hero-content { max-width: 720px; padding: 16px; }

    /* Ajuste del logo */
    header .logo img { height: 60px; width: auto; display: block; }

    /* Botón Cerrar Sesión fijo en esquina superior derecha */
    .logout-btn {
      position: fixed;
      top: 16px;
      right: 16px;
      background: #ab3ed6;
      color: #fff;
      padding: 10px 14px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(171,62,214,0.35);
      z-index: 1000;
      text-decoration: none;
      line-height: 1;
      display: inline-block;
    }
    .logout-btn:hover { filter: brightness(0.95); }
  </style>
</head>
<body>
  <header>
    <div class="logo">
        <img src="../img/captura.jpg" alt="Logo de la empresa" >
    </div>
    <nav>
      <ul class="nav-links">
        <li><a href="./profes.php"><span class="nav-ic">🏠</span><span>Inicio</span></a></li>
        <li><a href="./Sesiones.php"><span class="nav-ic">📅</span><span>Sesiones pendientes</span></a></li>
        <li><a href="./TuHorario.php"><span class="nav-ic">👤</span><span>Perfil</span></a></li>
        <li><a href="./Agenda.php"><span class="nav-ic">🗓️</span><span>Agenda</span></a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h1>Bienvenido a tu espacio para controlar los datos de perfil</h1>
      <div class="welcome-line">Hola <?php echo htmlspecialchars($nombre_usuario); ?>, ¡nos alegra verte!</div>
      <p>Cuidar tu mente es el primer paso para cambiar tu vida.</p>

      <!-- Información del usuario logueado -->
      <div class="user-welcome">
        <h2>¡Hola <?php echo htmlspecialchars($nombre_usuario); ?>! 👋</h2>
        <p>📧 <?php echo htmlspecialchars($correo); ?></p>
        <p>Recuerda revisar si tienes nuevas citas y agendarlas.</p>
        <a href="profes.html" class="logout-btn">Cerrar Sesión</a>
      </div>

    </div>
  </section>

</body>
</html>