<?php
include 'conexion_be.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM paciente WHERE id_paciente = $id"; // <- corregido a 'pacientes'

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('✅ Paciente eliminado'); window.location.href='consulregis.php';</script>";
    } else {
        echo "<script>alert('❌ Error al eliminar'); window.location.href='consulregis.php';</script>";
    }
} else {
    header("Location: consulregis.php");
}
