<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Gestión de Citas Médicas</title>
  <link rel="stylesheet" href="formulario.css">
  <style>
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0, 0, 0, 0.6);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background-color: #ffffff;
      padding: 30px 25px;
      border-radius: 10px;
      text-align: center;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
      animation: fadeIn 0.3s ease-in-out;
    }

    .modal-content p {
      font-size: 17px;
      margin-bottom: 20px;
      color: #333;
    }

    .modal-content button {
      background-color: #28a745;
      color: #fff;
      padding: 10px 25px;
      font-size: 16px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .modal-content button:hover {
      background-color: #218838;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }
  </style>
</head>
<body>

<header>
  <img src="logo.png" alt="Logo" class="logo">
  <span class="title">SISTEMA DE GESTIÓN DE CITAS MÉDICAS</span>
</header>

<nav>
  <a href="form_paciente.php">Registrar paciente</a> |
  <a href="form_cita.php">Agendar cita</a> |
  <a href="consulcita.php">Consultar cita</a> |
  <a href="#">Registros</a>
</nav>

<div class="main-container">
  <div class="form-container">
    <h2>Registrar Paciente</h2>
    <form id="form-paciente" method="POST" action="guardar_paciente.php">
      <input type="text" placeholder="Nombre" name="nombre" required>
      <input type="text" placeholder="Apellido Paterno" name="ap_pat" required>
      <input type="text" placeholder="Apellido Materno" name="ap_mat" required>

      <label for="f_naci">Fecha de Nacimiento</label>
      <input type="date" name="f_naci" id="f_naci" required>

      <input type="number" placeholder="Edad" name="edad" id="edad" readonly>

      <select name="sexo" required>
        <option value="" disabled selected>Sexo</option>
        <option value="Femenino">Femenino</option>
        <option value="Masculino">Masculino</option>
        <option value="Otro">Otro</option>
      </select>

      <input type="tel" placeholder="Teléfono" name="telefono" required>
      <input type="text" placeholder="Alergias" name="alergias">

      <label for="tip_san">Tipo de sangre</label>
      <select name="tip_san" required>
        <option value="" disabled selected>Selecciona tipo de sangre</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
      </select>

      <button type="submit">Registrar</button>
    </form>
  </div>
</div>

<!-- Modal de éxito -->
<?php if (isset($_GET['exito']) && $_GET['exito'] == 1): ?>
  <div class="modal" id="modal-exito" style="display: flex;">
    <div class="modal-content">
      <p>✅ Paciente registrado correctamente.</p>
      <button onclick="cerrarModal()">Aceptar</button>
    </div>
  </div>
<?php endif; ?>

<footer>
  © Sistema de Gestión de Citas Médicas.
</footer>

<script>
  //campo de fecha de nacimiento
  document.getElementById('f_naci').addEventListener('change', function () {
    //convierte el valor (año-mes-dia)
    const nacimiento = new Date(this.value);
    //obtiene la fecha actual
    const hoy = new Date();
    //calcula direncia de años
    let edad = hoy.getFullYear() - nacimiento.getFullYear();
    //calcula diferencia de meses
    const mes = hoy.getMonth() - nacimiento.getMonth();
    if (mes < 0 || (mes === 0 && hoy.getDate() < nacimiento.getDate())) {
      edad--;
    }
    //coloca la edad calculada
    document.getElementById('edad').value = edad;
  });

  function cerrarModal() {
    document.getElementById('modal-exito').style.display = 'none';
    const url = new URL(window.location.href);
    url.searchParams.delete('exito');
    window.history.replaceState({}, document.title, url.toString());
  }

  // Eliminar el ?exito=1 de la URL si existe al cargar
  window.onload = function () {
    const modal = document.getElementById("modal-exito");
    if (modal) {
      const url = new URL(window.location.href);
      url.searchParams.delete('exito');
      window.history.replaceState({}, document.title, url.toString());
    }
  };
</script>

</body>
</html>
