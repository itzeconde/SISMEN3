<?php
$conexion = new mysqli("localhost", "root", "", "sismen.2");
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$id_cita = $_POST['id_cita'];
$id_paciente = $_POST['paciente_id'];
$especialidad = $_POST['especialidad'];
$doctor = $_POST['doctor'];
$sintomas = $_POST['sintomas'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];

$sql = "UPDATE cita SET 
    especialidad = '$especialidad', 
    doctor = '$doctor', 
    sintomas = '$sintomas', 
    fecha = '$fecha', 
    hora = '$hora' 
    WHERE id_cita = $id_cita";

if ($conexion->query($sql) === TRUE) {
    echo "<script>
        alert('✅ Cita actualizada correctamente.');
        window.location.href = 'consulcita.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Error: no se pudo actualizar la cita.');
        window.history.back();
    </script>";
}
?>
