<?php
include('conexion_be.php'); // Asegúrate que esta conexión esté bien configurada

// Buscar por nombre
$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($conexion, $_GET['busqueda']) : '';

// Consulta SQL
$sql = "SELECT * FROM paciente";
if ($busqueda != '') {
    $sql .= " WHERE nombre LIKE '%$busqueda%' OR ap_pat LIKE '%$busqueda%' OR ap_mat LIKE '%$busqueda%'";
}
$sql .= " ORDER BY id_paciente DESC";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Registros - Sistema de Citas</title>
  <link rel="stylesheet" href="consulregis.css" />
  <style>
    table img {
      width: 20px;
      cursor: pointer;
    }
    .busqueda {
      margin-bottom: 20px;
      text-align: center;
    }
    .busqueda input[type="text"] {
      padding: 8px;
      width: 60%;
      font-size: 16px;
      border-radius: 4px;
      border: 1px solid #ccc;
    }
    .busqueda button {
      padding: 8px 12px;
      font-size: 16px;
      border-radius: 4px;
      border: none;
      background-color: #4CAF50;
      color: white;
      cursor: pointer;
    }
    .busqueda button:hover {
      background-color: #388e3c;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <img src="logo.png" alt="Logo del sistema" />
    </div>
    <h1>SISTEMA DE GESTIÓN DE CITAS MÉDICAS</h1>
  </header>

  <nav>
    <a href="#">Registrar paciente</a> |
    <a href="#">Agendar cita</a> |
    <a href="#">Consultar cita</a> |
    <a href="#" class="activo">Registros</a>
  </nav>

  <main>
    <h2>Registros de Pacientes</h2>

    <div class="busqueda">
      <form method="GET" action="">
        <input type="text" name="busqueda" placeholder="🔍 Buscar por nombre o apellido" value="<?= htmlspecialchars($busqueda) ?>" />
        <button type="submit">Buscar</button>
        <button type="button" onclick="window.location.href='registros.php'">Limpiar</button>
      </form>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>A. Paterno</th>
          <th>A. Materno</th>
          <th>Teléfono</th>
          <th>Edad</th>
          <th>Sexo</th>
          <th>F. Nacimiento</th>
          <th>Tipo Sangre</th>
          <th>Alergias</th>
          <th>Editar</th>
          <th>Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
            <tr>
              <td><?= $row['id_paciente'] ?></td>
              <td><?= htmlspecialchars($row['nombre']) ?></td>
              <td><?= htmlspecialchars($row['ap_pat']) ?></td>
              <td><?= htmlspecialchars($row['ap_mat']) ?></td>
              <td><?= htmlspecialchars($row['telefono']) ?></td>
              <td><?= htmlspecialchars($row['edad']) ?></td>
              <td><?= htmlspecialchars($row['sexo']) ?></td>
              <td><?= htmlspecialchars($row['f_naci']) ?></td>
              <td><?= htmlspecialchars($row['tip_san']) ?></td>
              <td><?= htmlspecialchars($row['alergias']) ?></td>
              <td>
                <a href="editar_paciente.php?id=<?= $row['id_paciente'] ?>">
                  <img src="editar.jpeg" alt="Editar" title="Editar">
                </a>
              </td>
              <td>
                <a href="#" onclick="confirmarEliminacion(<?= $row['id_paciente'] ?>)">
                  <img src="eliminar.jpeg" alt="Eliminar" title="Eliminar">
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="12">No se encontraron registros.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </main>

  <footer>
    <p>© Sistema de Gestión de Citas Médicas.</p>
  </footer>

  <script>
    function confirmarEliminacion(id) {
      if (confirm("¿Estás seguro de eliminar este paciente?")) {
        window.location.href = "eliminar_paciente.php?id=" + id;
      }
    }
  </script>
</body>
</html>
