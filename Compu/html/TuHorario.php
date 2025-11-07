<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: profes.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Conectar a base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mibase_local";

$conn = new mysqli($servername, $username, $password, $dbname);

// Obtener información del perfil actual
$sql = "SELECT * FROM perfiles WHERE usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$perfil = $result->fetch_assoc() ?? [];


// Valores por defecto si no existe perfil
$nombre = $perfil['nombre'] ?? '';
$descripcion = $perfil['descripcion'] ?? '';
$foto_perfil = $perfil['foto_perfil'] ?? '';
$hora_inicio = $perfil['hora_inicio'] ?? '';
$hora_fin = $perfil['hora_fin'] ?? '';
$dias_disponibles = $perfil['dias_disponibles'] ? json_decode($perfil['dias_disponibles'], true) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tu Horario | Tu espacio emocional</title>
  <link rel="stylesheet" href="../general.css" />
  <link rel="stylesheet" href="./style.css" />
  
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

  <div class="container">
    <form action="guardar_perfil.php" method="POST" enctype="multipart/form-data">
      <!-- Perfil -->
      <div class="perfil">
        <h2>Perfil</h2>
        <img id="fotoPerfil" src="<?php echo htmlspecialchars($foto_perfil); ?>" alt="Foto de perfil">
        <input type="file" name="foto" id="inputFoto" accept="image/*">

        <label>Nombre:</label>
        <input type="text" name="nombre" id="nombre" placeholder="Escribe tu nombre" value="<?php echo htmlspecialchars($nombre); ?>">

        <label>Descripción:</label>
        <textarea name="descripcion" id="descripcion" placeholder="Escribe una breve descripción"><?php echo htmlspecialchars($descripcion); ?></textarea>
      </div>

      <hr>

      <!-- Horario de Atención -->
      <h3>Horario de Atención</h3>
      <label>Hora de inicio:</label>
      <input type="time" name="hora_inicio" id="horaInicio" value="<?php echo $hora_inicio; ?>">
      <label>Hora de fin:</label>
      <input type="time" name="hora_fin" id="horaFin" value="<?php echo $hora_fin; ?>"><br><br>

      <!-- Días de disponibilidad -->
      <div class="indisponibilidad">
        <h2>Días de disponibilidad</h2>
        <div class="dias">
          <?php
          $dias_semana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
          foreach ($dias_semana as $dia) {
              $checked = in_array($dia, $dias_disponibles) ? 'checked' : '';
              echo "<label><input type='checkbox' name='dias[]' value='$dia' $checked> $dia</label>";
          }
          ?>
        </div>
        <button type="submit">Guardar Todo</button>
      </div>
    </form>
  </div>


  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: transparent;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 640px;
      width: 100%;
      margin: 32px auto;
      background-color: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      flex: 1 1 auto;
    }

    h2 {
      text-align: center;
      color: #ab3ed6;
    }

    .perfil, .indisponibilidad {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 10px;
    }

    input[type="text"],
    textarea,
    input[type="file"],
    input[type="time"] {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }

    textarea {
      resize: vertical;
    }

    button {
      margin-top: 15px;
      width: 100%;
      padding: 10px;
      background-color: #ab3ed6;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #1f5175;
    }

    .dias {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 8px;
      margin-top: 10px;
    }

    #fotoPerfil {
      display: block;
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin: 10px auto;
      background-color: #ddd;
    }
  </style>

  <script>
    // Vista previa de la foto
    document.getElementById('inputFoto').addEventListener('change', function() {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('fotoPerfil').src = e.target.result;
        }
        reader.readAsDataURL(file);
      }
    });
  </script>
</body>
</html>