<?php
header('Content-Type: application/json');

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "sismen.2");
if ($conexion->connect_error) {
    echo json_encode([]);
    exit;
}

// Recibir parámetros
$fecha = $_GET['fecha'] ?? '';
$doctor = $_GET['doctor'] ?? '';

// Definir todos los horarios posibles (puedes ajustar aquí)
$horariosTodos = [
    '08:00', '08:30', '09:00', '09:30',
    '10:00', '10:30', '11:00', '11:30',
    '12:00', '12:30', '13:00', '13:30',
    '14:00', '14:30', '15:00', '15:30',
    '16:00', '16:30', '17:00', '17:30'
];

if ($fecha && $doctor) {
    // Obtener horarios ocupados para el doctor y fecha
    $stmt = $conexion->prepare("SELECT hora FROM cita WHERE fecha = ? AND doctor = ?");
    $stmt->bind_param("ss", $fecha, $doctor);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $horariosOcupados = [];
    while ($row = $resultado->fetch_assoc()) {
        $horariosOcupados[] = $row['hora'];
    }
    $stmt->close();

    // Calcular horarios disponibles
    $horariosDisponibles = array_diff($horariosTodos, $horariosOcupados);

    // Enviar JSON con horarios disponibles ordenados
    echo json_encode(array_values($horariosDisponibles));
} else {
    echo json_encode([]);
}

$conexion->close();
