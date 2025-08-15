<?php
$conexion = new mysqli("localhost", "root", "", "sismen.2");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Obtener todos los pacientes para autocompletar
$sql = "SELECT id_paciente, nombre, ap_pat, ap_mat FROM paciente ORDER BY nombre ASC";
$resultado = $conexion->query($sql);

// Crear un array de pacientes para JavaScript
$pacientes = [];
while ($row = $resultado->fetch_assoc()) {
    $pacientes[] = [
        'id' => $row['id_paciente'],
        'nombre_completo' => $row['nombre'] . " " . $row['ap_pat'] . " " . $row['ap_mat']
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agendar Cita Médica</title>
  <link rel="stylesheet" href="from_cita.css">
</head>
<body>

<header>
  <img src="logo.png" alt="Logo" class="logo">
  <span class="title">SISTEMA DE GESTIÓN DE CITAS MÉDICAS</span>
</header>

<nav>
  <a href="FormularioP.php">Registrar paciente</a> |
  <a href="form_cita.php">Agendar cita</a> |
  <a href="consulcita.php">Consultar cita</a> |
  <a href="consulregis.php">Registros</a>
</nav>

<div class="main-container">
  <div class="form-container">
    <h2>Agendar Cita</h2>

    <form action="guardar_cita.php" method="POST">
      <!-- Paciente con autocompletado -->
      <label for="paciente_nombre">Paciente</label>
      <input type="text" id="paciente_nombre" name="paciente_nombre" placeholder="Escribe el nombre del paciente" autocomplete="off" required>
      <input type="hidden" id="paciente_id" name="paciente_id">

      <!-- Lista de sugerencias -->
      <ul id="sugerencias" class="sugerencias"></ul>

      <!-- Especialidad -->
      <label for="especialidad">Especialidad</label>
      <select name="especialidad" id="especialidad" required>
        <option value="" disabled selected>Selecciona una especialidad</option>
        <option value="Pediatría">Pediatría</option>
        <option value="Odontologia">Odontologia</option>
        <option value="Ginecología">Ginecología</option>
        <option value="Med General">Med General</option>
      </select>

      <!-- Doctor -->
      <label for="doctor">Doctor</label>
      <select name="doctor" id="doctor" required>
        <option value="" disabled selected>Selecciona un doctor</option>
      </select>

      <!-- Síntomas -->
      <label for="sintomas">Síntomas</label>
      <textarea name="sintomas" id="sintomas" rows="3" placeholder="Describa los síntomas..."></textarea>

      <!-- Fecha -->
      <label for="fecha">Fecha de la cita</label>
      <input type="date" name="fecha" id="fecha" required>

      <!-- Hora -->
      <label for="hora">Hora</label>
      <select name="hora" id="hora" required>
        <option value="" disabled selected>Selecciona una hora</option>
      </select>

      <button type="submit">Agendar</button>
    </form>
  </div>
</div>

<footer>
  © Sistema de Gestión de Citas Médicas.
</footer>

<script>
  const pacientes = <?= json_encode($pacientes) ?>;
  const inputNombre = document.getElementById('paciente_nombre');
  const inputId = document.getElementById('paciente_id');
  const sugerencias = document.getElementById('sugerencias');

  inputNombre.addEventListener('input', function() {
    const valor = this.value.toLowerCase();
    sugerencias.innerHTML = '';

    if (!valor) {
      inputId.value = '';
      return;
    }

    const filtrados = pacientes.filter(p => p.nombre_completo.toLowerCase().includes(valor));
    filtrados.forEach(p => {
      const li = document.createElement('li');
      li.textContent = p.nombre_completo;
      li.addEventListener('click', () => {
        inputNombre.value = p.nombre_completo;
        inputId.value = p.id;
        sugerencias.innerHTML = '';
      });
      sugerencias.appendChild(li);
    });
  });

  document.addEventListener('click', function(e) {
    if (e.target !== inputNombre) {
      sugerencias.innerHTML = '';
    }
  });

  const doctoresPorEspecialidad = {
    'Pediatría': ['Dra. Mariana Torres', 'Dr. Luis Ramírez'],
    'Odontologia': ['Dr. Javier Ortega', 'Dra. Carmen Lozano'],
    'Ginecología': ['Dra. Paola Villanueva', 'Dr. Miguel Herrera'],
    'Med General': ['Dr. Andrés Gómez', 'Dra. Elisa Domínguez']
  };

  document.getElementById('especialidad').addEventListener('change', function () {
    const seleccionada = this.value;
    const doctorSelect = document.getElementById('doctor');
    doctorSelect.innerHTML = '<option value="" disabled selected>Selecciona un doctor</option>';
    (doctoresPorEspecialidad[seleccionada] || []).forEach(doctor => {
      const opt = document.createElement('option');
      opt.value = doctor;
      opt.textContent = doctor;
      doctorSelect.appendChild(opt);
    });
  });

  document.getElementById('fecha').addEventListener('change', cargarHorarios);
  document.getElementById('doctor').addEventListener('change', cargarHorarios);

  function cargarHorarios() {
    const fecha = document.getElementById('fecha').value;
    const doctor = document.getElementById('doctor').value;
    const horaSelect = document.getElementById('hora');

    if (!fecha || !doctor) {
      horaSelect.innerHTML = '<option disabled selected>Selecciona fecha y doctor</option>';
      return;
    }

    fetch(`obtener_horarios.php?fecha=${fecha}&doctor=${encodeURIComponent(doctor)}`)
      .then(res => res.json())
      .then(horarios => {
        horaSelect.innerHTML = '';

        if (horarios.length === 0) {
          const option = document.createElement('option');
          option.disabled = true;
          option.selected = true;
          option.textContent = 'No hay horarios disponibles';
          horaSelect.appendChild(option);
        } else {
          const placeholder = document.createElement('option');
          placeholder.disabled = true;
          placeholder.selected = true;
          placeholder.textContent = 'Selecciona una hora';
          horaSelect.appendChild(placeholder);

          horarios.forEach(hora => {
            const option = document.createElement('option');
            option.value = hora;
            option.textContent = hora;
            horaSelect.appendChild(option);
          });
        }
      });
  }
</script>

<style>
  .sugerencias {
    list-style: none;
    padding: 0;
    margin: 0;
    border: 1px solid #ccc;
    max-height: 150px;
    overflow-y: auto;
    position: absolute;
    background: white;
    width: 100%;
    z-index: 1000;
  }
  .sugerencias li {
    padding: 5px;
    cursor: pointer;
  }
  .sugerencias li:hover {
    background-color: #f0f0f0;
  }
</style>

</body>
</html>
