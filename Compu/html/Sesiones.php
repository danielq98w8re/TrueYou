<?php
// Conexión a la base de datos
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "mibase_local";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_errno) {
    die("Error de conexión: " . $conn->connect_error);
}

// Manejo de eliminación via POST (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $telefono = $_POST['telefono'] ?? '';
    $fecha_hora = $_POST['fecha_hora'] ?? '';

    if ($telefono !== '' && $fecha_hora !== '') {
        $stmtDel = $conn->prepare("DELETE FROM agendas WHERE telefono = ? AND fecha_hora = ?");
        $stmtDel->bind_param('ss', $telefono, $fecha_hora);
        $ok = $stmtDel->execute();
        header('Content-Type: application/json');
        echo json_encode(['success' => $ok]);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Parámetros incompletos']);
        exit;
    }
}

// Obtener todas las citas agendadas desde la base de datos
$citasAgendadas = [];
$sql = "SELECT nombre_cliente AS nombre, 
               telefono, 
               DAY(fecha_hora) AS dia, 
               MONTH(fecha_hora) AS mes, 
               YEAR(fecha_hora) AS anio, 
               DATE_FORMAT(fecha_hora, '%H:%i') AS hora,
               DATE_FORMAT(fecha_hora, '%Y-%m-%d %H:%i:%s') AS fecha_hora_full
        FROM agendas
        ORDER BY fecha_hora ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Puedes agregar aquí el campo comentario si lo tienes en tu tabla
        $row['comentario'] = $row['comentario'] ?? ""; // O ajusta según el nombre real del campo
        $citasAgendadas[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Citas Agendadas | Tu espacio emocional</title>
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
    <h2>Citas Agendadas</h2>
    <ul id="listaCitas">
      <!-- Citas desde la base de datos -->
      <?php if (count($citasAgendadas) > 0): ?>
        <?php foreach ($citasAgendadas as $cita): ?>
          <li class="cita-item" data-source="db" data-telefono="<?= htmlspecialchars($cita['telefono']) ?>" data-fecha-hora="<?= htmlspecialchars($cita['fecha_hora_full']) ?>">
            <button class="delete-btn" title="Eliminar">&#10005;</button>
            <div class="cita-content">
              <strong><?= htmlspecialchars($cita["nombre"]) ?></strong>
              <div class="cita-meta">Tel: <?= htmlspecialchars($cita["telefono"]) ?> 
                • <?= htmlspecialchars($cita["dia"]) ?>/<?= htmlspecialchars($cita["mes"]) ?>/<?= htmlspecialchars($cita["anio"]) ?> a las <?= htmlspecialchars($cita["hora"]) ?></div>
              <?php if (!empty($cita["comentario"])): ?>
                <em class="cita-coment"><?= htmlspecialchars($cita["comentario"]) ?></em>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      <?php else: ?>
        <li>No hay citas agendadas.</li>
      <?php endif; ?>
    </ul>
  </div>

  <script>
    const lista = document.getElementById('listaCitas');

    // Render de citas desde localStorage con botón eliminar
    let citas = JSON.parse(localStorage.getItem('citas')) || [];
    if (citas.length > 0) {
      citas.forEach((cita, idx) => {
        const item = document.createElement('li');
        item.className = 'cita-item';
        item.dataset.source = 'local';
        item.dataset.localIndex = String(idx);
        item.innerHTML = `
          <button class="delete-btn" title="Eliminar">&#10005;</button>
          <div class="cita-content">
            <strong>${cita.nombre}</strong>
            <div class="cita-meta">${cita.dia}/${cita.mes}/${cita.anio} a las ${cita.hora}</div>
            ${cita.comentario ? `<em class="cita-coment">${cita.comentario}</em>` : ''}
          </div>
        `;
        lista.appendChild(item);
      });
    }

    // Delegación para eliminar (DB y LocalStorage)
    lista.addEventListener('click', async (e) => {
      const btn = e.target.closest('.delete-btn');
      if (!btn) return;
      const li = btn.closest('.cita-item');
      if (!li) return;

      if (li.dataset.source === 'db') {
        const telefono = li.dataset.telefono;
        const fecha_hora = li.dataset.fechaHora || li.getAttribute('data-fecha-hora');
        try {
          const resp = await fetch('Sesiones.php', {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: new URLSearchParams({ action: 'delete', telefono, fecha_hora })
          });
          const data = await resp.json();
          if (data.success) {
            li.remove();
          } else {
            alert('No se pudo eliminar la cita.');
          }
        } catch (err) {
          alert('Error al eliminar la cita.');
        }
      } else if (li.dataset.source === 'local') {
        const idx = parseInt(li.dataset.localIndex, 10);
        let arr = JSON.parse(localStorage.getItem('citas')) || [];
        if (!isNaN(idx)) {
          arr.splice(idx, 1);
          localStorage.setItem('citas', JSON.stringify(arr));
        }
        li.remove();
      }
    });
  </script>

  <style>
    .container {
      max-width: 640px;
      width: 100%;
      margin: 32px auto;
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    }
    h2 {
        margin-top: 50px;
        text-align: center;
        color:#ab3ed6
    }
    #listaCitas {
      list-style: none;
      padding: 0;
      margin: 0;
      margin-top: 50px;
    }
    
    /* Item de cita con botón eliminar */
    .cita-item {
      position: relative;
      background: #fff;
      border-left: 6px solid #4a90e2;
      padding: 14px 16px 14px 48px; /* espacio para botón */
      margin-bottom: 12px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.06);
      display: flex;
      gap: 10px;
      align-items: flex-start;
    }
    .cita-item .cita-content { flex: 1; }
    .cita-item .cita-meta { color: #555; font-size: 14px; margin-top: 2px; }
    .cita-item .cita-coment { color: #777; font-size: 13px; display: block; margin-top: 6px; }
    
    .delete-btn {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      width: 28px;
      height: 28px;
      border: 2px solid #e57373;
      border-radius: 8px;
      background: #fff;
      color: #e53935;
      font-weight: bold;
      line-height: 24px;
      text-align: center;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .delete-btn:hover {
      background: #e53935;
      color: #fff;
      border-color: #e53935;
    }
    
    #listaCitas li strong { font-size: 17px; font-weight: bold; color: #333; }
    #listaCitas li em { font-size: 13px; color: #777; margin-top: 4px; font-style: italic; }
  </style>
</body>
</html>