<?php
include 'conexion_be.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($conexion->query("DELETE FROM cita WHERE id_cita = $id") === TRUE) {
        echo "<script>
            alert('✅ Cita eliminada correctamente.');
            window.location.href = 'consulcita.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Error: No se pudo eliminar la cita.');
            window.location.href = 'consultar_citas.php';
        </script>";
    }
} else {
    header("Location: consultar_citas.php");
    exit;
}
?>
