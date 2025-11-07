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

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Agenda | Tu espacio emocional</title>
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

  <div class="agenda-wrapper">
    <div class="agenda-header">
      <div class="controls">
        <button class="nav-btn" id="prevMonth" title="Mes anterior">⟨</button>
        <select id="monthSelect" aria-label="Mes">
          <option value="0">Enero</option>
          <option value="1">Febrero</option>
          <option value="2">Marzo</option>
          <option value="3">Abril</option>
          <option value="4">Mayo</option>
          <option value="5">Junio</option>
          <option value="6">Julio</option>
          <option value="7">Agosto</option>
          <option value="8">Septiembre</option>
          <option value="9">Octubre</option>
          <option value="10">Noviembre</option>
          <option value="11">Diciembre</option>
        </select>
        <input type="number" id="yearInput" aria-label="Año" min="1900" max="2500" step="1" />
        <button class="nav-btn" id="nextMonth" title="Mes siguiente">⟩</button>
      </div>
      <div class="current-label" id="currentLabel" style="font-weight:600;color:#333"></div>
    </div>

    <div class="calendar">
      <div class="weekdays">
        <div class="weekday">Lun</div>
        <div class="weekday">Mar</div>
        <div class="weekday">Mié</div>
        <div class="weekday">Jue</div>
        <div class="weekday">Vie</div>
        <div class="weekday">Sáb</div>
        <div class="weekday">Dom</div>
      </div>
      <div class="days" id="days"></div>
    </div>
  </div>

  <div class="modal-backdrop" id="modal">
    <div class="modal">
      <h3 id="modalTitle">Nota del día</h3>
      <textarea id="noteText" placeholder="Escribe una nota para este día..."></textarea>
      <div class="actions">
        <button class="btn btn-danger" id="deleteNote">Eliminar</button>
        <button class="btn btn-secondary" id="cancelNote">Cancelar</button>
        <button class="btn btn-primary" id="saveNote">Guardar</button>
      </div>
    </div>
  </div>

  <style>
    .agenda-wrapper { max-width: 900px; margin: 32px auto; background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
    .agenda-header { display: flex; gap: 12px; align-items: center; justify-content: space-between; flex-wrap: wrap; }
    .agenda-header .controls { display: flex; gap: 10px; align-items: center; }
    .agenda-header select, .agenda-header input[type="number"] { padding: 8px 10px; border-radius: 8px; border: 1px solid #ddd; min-width: 120px; }
    .nav-btn { padding: 8px 12px; border-radius: 8px; border: 1px solid #ddd; background: #f7f7f7; cursor: pointer; }
    .nav-btn:hover { background: #eee; }
    .calendar { margin-top: 16px; }
    .weekdays, .days { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; }
    .weekday { text-align: center; font-weight: 600; color: #555; padding: 6px 0; }
    .day { background: #fafafa; border: 1px solid #eee; min-height: 92px; border-radius: 10px; position: relative; padding: 8px; cursor: pointer; transition: box-shadow 0.2s ease; }
    .day:hover { box-shadow: 0 4px 10px rgba(0,0,0,0.06); }
    .day .date { font-size: 14px; font-weight: 600; color: #333; }
    .day .note-dot { position: absolute; right: 8px; bottom: 8px; width: 10px; height: 10px; border-radius: 50%; background: #ab3ed6; display: none; }
    .day.has-note .note-dot { display: block; }
    .day.today { border-color: #ab3ed6; box-shadow: 0 0 0 2px rgba(171,62,214,0.15) inset; }
    .day.out { opacity: 0.45; }
    .modal-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.4); display: none; align-items: center; justify-content: center; z-index: 50; }
    .modal { width: min(520px, 92vw); background: #fff; border-radius: 12px; padding: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
    .modal h3 { margin: 0 0 10px 0; color: #ab3ed6; }
    .modal textarea { width: 100%; min-height: 140px; padding: 10px; border-radius: 10px; border: 1px solid #ddd; resize: vertical; }
    .modal .actions { margin-top: 12px; display: flex; gap: 10px; justify-content: flex-end; }
    .modal .btn { padding: 10px 14px; border-radius: 10px; border: none; cursor: pointer; font-weight: 600; }
    .btn-primary { background: #ab3ed6; color: #fff; }
    .btn-secondary { background: #f1f1f1; }
    .btn-danger { background: #e53935; color: #fff; }
  </style>

  <script>
    const monthNames = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
    const daysEl = document.getElementById('days');
    const monthSelect = document.getElementById('monthSelect');
    const yearInput = document.getElementById('yearInput');
    const currentLabel = document.getElementById('currentLabel');

    const modal = document.getElementById('modal');
    const noteText = document.getElementById('noteText');
    const modalTitle = document.getElementById('modalTitle');
    const btnSave = document.getElementById('saveNote');
    const btnCancel = document.getElementById('cancelNote');
    const btnDelete = document.getElementById('deleteNote');

    let current = new Date();
    let selectedISO = null;

    function pad(n){ return n.toString().padStart(2,'0'); }
    function toISO(y,m,d){ return `${y}-${pad(m+1)}-${pad(d)}`; }
    function getNotes(){ try { return JSON.parse(localStorage.getItem('agendaNotes')||'{}'); } catch(e){ return {}; } }
    function setNotes(obj){ localStorage.setItem('agendaNotes', JSON.stringify(obj)); }

    function render(){
      const y = current.getFullYear();
      const m = current.getMonth();
      monthSelect.value = String(m);
      yearInput.value = y;
      currentLabel.textContent = `${monthNames[m]} ${y}`;

      daysEl.innerHTML = '';
      const first = new Date(y,m,1);
      const last = new Date(y,m+1,0);
      let startIndex = first.getDay();
      startIndex = startIndex === 0 ? 7 : startIndex; // 1..7 (lunes primero)
      const prevDays = startIndex - 1;

      const total = prevDays + last.getDate();
      const today = new Date();
      const notes = getNotes();

      for(let i=0;i<prevDays;i++){
        const cell = document.createElement('div');
        cell.className = 'day out';
        daysEl.appendChild(cell);
      }

      for(let d=1; d<=last.getDate(); d++){
        const iso = toISO(y,m,d);
        const cell = document.createElement('div');
        cell.className = 'day';
        if (today.getFullYear()===y && today.getMonth()===m && today.getDate()===d){
          cell.classList.add('today');
        }
        if (notes[iso] && notes[iso].trim() !== ''){
          cell.classList.add('has-note');
        }
        cell.dataset.iso = iso;
        cell.innerHTML = `<div class=\"date\">${d}</div><span class=\"note-dot\"></span>`;
        cell.addEventListener('click', () => openEditor(iso));
        daysEl.appendChild(cell);
      }

      const remaining = (7 - (total % 7)) % 7;
      for(let i=0;i<remaining;i++){
        const cell = document.createElement('div');
        cell.className = 'day out';
        daysEl.appendChild(cell);
      }
    }

    function openEditor(iso){
      selectedISO = iso;
      const notes = getNotes();
      noteText.value = notes[iso] || '';
      const [Y,M,D] = iso.split('-');
      modalTitle.textContent = `Nota del ${D}/${M}/${Y}`;
      modal.style.display = 'flex';
      noteText.focus();
    }
    function closeEditor(){ modal.style.display = 'none'; selectedISO = null; }

    btnSave.addEventListener('click', () => {
      if (!selectedISO) return;
      const notes = getNotes();
      notes[selectedISO] = noteText.value || '';
      setNotes(notes);
      closeEditor();
      render();
    });
    btnCancel.addEventListener('click', closeEditor);
    btnDelete.addEventListener('click', () => {
      if (!selectedISO) return;
      const notes = getNotes();
      delete notes[selectedISO];
      setNotes(notes);
      closeEditor();
      render();
    });
    modal.addEventListener('click', (e) => { if (e.target === modal) closeEditor(); });

    document.getElementById('prevMonth').addEventListener('click', () => {
      current.setMonth(current.getMonth()-1);
      render();
    });
    document.getElementById('nextMonth').addEventListener('click', () => {
      current.setMonth(current.getMonth()+1);
      render();
    });
    monthSelect.addEventListener('change', () => { current.setMonth(parseInt(monthSelect.value,10)); render(); });
    yearInput.addEventListener('change', () => { const y = parseInt(yearInput.value,10)||current.getFullYear(); current.setFullYear(y); render(); });

    render();
  </script>
  <script>
    // Transición de salida al navegar (consistente con otras páginas)
    document.addEventListener('click', function (e) {
      const a = e.target.closest('a');
      if (!a) return;
      const href = a.getAttribute('href');
      if (!href || href.startsWith('#') || a.target === '_blank' || href.startsWith('mailto:') || href.startsWith('tel:')) return;
      const url = new URL(href, window.location.href);
      if (url.origin !== window.location.origin) return;
      e.preventDefault();
      document.body.classList.add('fade-out');
      setTimeout(() => { window.location.href = url.href; }, 200);
    });
  </script>
</body>
</html>