<?php
$conexion = new mysqli("localhost", "root", "", "sismen.2");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID de cita no especificado.");
}

$citaQuery = $conexion->query("SELECT * FROM cita WHERE id_cita = $id");
if ($citaQuery->num_rows === 0) {
    die("Cita no encontrada.");
}

$cita = $citaQuery->fetch_assoc();

$pacienteQuery = $conexion->query("SELECT nombre, ap_pat, ap_mat FROM paciente WHERE id_paciente = {$cita['id_paciente']}");
$paciente = $pacienteQuery->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Cita</title>
  <link rel="stylesheet" href="from_cita.css">
</head>
<body>

<header>
  <img src="logo.png" alt="Logo" class="logo">
  <span class="title">Editar Cita</span>
</header>

<div class="main-container">
  <div class="form-container">
    <h2>Editar Cita</h2>

    <?php if (isset($_GET['estado'])): ?>
      <div style="padding: 10px; color: white; margin-bottom: 15px;
                  background-color: <?= $_GET['estado'] === 'exito' ? '#4CAF50' : '#f44336' ?>;">
        <?= $_GET['estado'] === 'exito' ? '✅ Cita actualizada correctamente.' : '❌ Error: no se pudo actualizar la cita.' ?>
      </div>
    <?php endif; ?>

    <form action="actualizar_cita.php" method="POST">
      <input type="hidden" name="id_cita" value="<?= $cita['id_cita'] ?>">

      <!-- Paciente (no editable) -->
      <label for="paciente">Paciente</label>
      <input type="text" id="paciente" value="<?= $paciente['nombre'] . ' ' . $paciente['ap_pat'] . ' ' . $paciente['ap_mat'] ?>" disabled>
      <input type="hidden" name="paciente_id" value="<?= $cita['id_paciente'] ?>">

      <!-- Especialidad -->
      <label for="especialidad">Especialidad</label>
      <select name="especialidad" id="especialidad" required>
        <option value="" disabled>Selecciona una especialidad</option>
        <?php
        $especialidades = ["Pediatría", "Odontologia", "Ginecología", "Med General"];
        foreach ($especialidades as $esp):
        ?>
          <option value="<?= $esp ?>" <?= $cita['especialidad'] == $esp ? 'selected' : '' ?>><?= $esp ?></option>
        <?php endforeach; ?>
      </select>

      <!-- Doctor -->
      <label for="doctor">Doctor</label>
      <select name="doctor" id="doctor" required>
        <option value="<?= $cita['doctor'] ?>" selected><?= $cita['doctor'] ?></option>
      </select>

      <!-- Síntomas -->
      <label for="sintomas">Síntomas</label>
      <textarea name="sintomas" id="sintomas" rows="3"><?= $cita['sintomas'] ?></textarea>

      <!-- Fecha -->
      <label for="fecha">Fecha</label>
      <input type="date" name="fecha" id="fecha" value="<?= $cita['fecha'] ?>" required>

      <!-- Hora -->
      <label for="hora">Hora</label>
      <select name="hora" id="hora" required>
        <option value="<?= $cita['hora'] ?>" selected><?= $cita['hora'] ?></option>
      </select>

      <button type="submit">Actualizar Cita</button>
    </form>
  </div>
</div>

<script>
  const doctoresPorEspecialidad = {
    'Pediatría': ['Dra. Mariana Torres', 'Dr. Luis Ramírez'],
    'Odontologia': ['Dr. Javier Ortega', 'Dra. Carmen Lozano'],
    'Ginecología': ['Dra. Paola Villanueva', 'Dr. Miguel Herrera'],
    'Med General': ['Dr. Andrés Gómez', 'Dra. Elisa Domínguez']
  };

  document.getElementById('especialidad').addEventListener('change', function () {
    const especialidad = this.value;
    const doctorSelect = document.getElementById('doctor');
    doctorSelect.innerHTML = '<option value="" disabled selected>Selecciona un doctor</option>';
    (doctoresPorEspecialidad[especialidad] || []).forEach(doctor => {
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

    fetch(`obtener_horarios.php?fecha=${fecha}&doctor=${encodeURIComponent(doctor)}&id_excluir=<?= $cita['id_cita'] ?>`)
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

</body>
</html>
