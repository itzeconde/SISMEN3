<?php
$conexion = new mysqli("localhost", "root", "", "sismen.2");

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Recibir datos
$nombre    = trim($_POST['nombre'] ?? '');
$ap_pat    = trim($_POST['ap_pat'] ?? '');
$ap_mat    = trim($_POST['ap_mat'] ?? '');
$f_naci    = trim($_POST['f_naci'] ?? '');
$edad      = trim($_POST['edad'] ?? '');
$sexo      = trim($_POST['sexo'] ?? '');
$telefono  = trim($_POST['telefono'] ?? '');
$alergias  = trim($_POST['alergias'] ?? '');
$tip_san   = trim($_POST['tip_san'] ?? '');

// ----------------- VALIDACIONES ----------------- //

// 1. Validar campos vacíos obligatorios
if (empty($nombre) || empty($ap_pat) || empty($ap_mat) || empty($f_naci) || 
    empty($edad) || empty($sexo) || empty($telefono) || empty($tip_san)) {
    die("❌ Error: Todos los campos obligatorios deben llenarse.");
}

// 2. Validar que nombre y apellidos solo tengan letras
$soloLetras = "/^[a-zA-ZÁÉÍÓÚáéíóúÑñ ]+$/u";

if (!preg_match($soloLetras, $nombre)) {
    die("❌ Error: El nombre solo debe contener letras y espacios.");
}
if (!preg_match($soloLetras, $ap_pat)) {
    die("❌ Error: El apellido paterno solo debe contener letras y espacios.");
}
if (!preg_match($soloLetras, $ap_mat)) {
    die("❌ Error: El apellido materno solo debe contener letras y espacios.");
}

// 3. Validar edad como número
if (!is_numeric($edad) || $edad <= 0) {
    die("❌ Error: La edad debe ser un número válido.");
}

// 4. Validar teléfono (exactamente 10 dígitos)
if (!preg_match("/^[0-9]{10}$/", $telefono)) {
    die("❌ Error: El teléfono debe contener exactamente 10 dígitos.");
}
// ----------------------------------------------- //


// Insertar con prepared statements
$stmt = $conexion->prepare("INSERT INTO paciente 
    (nombre, ap_pat, ap_mat, f_naci, edad, sexo, telefono, alergias, tip_san) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssissss", $nombre, $ap_pat, $ap_mat, $f_naci, $edad, $sexo, $telefono, $alergias, $tip_san);

if ($stmt->execute()) {
    header("Location: FormularioP.php?exito=1");
    exit;
} else {
    echo "❌ Error al registrar: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
