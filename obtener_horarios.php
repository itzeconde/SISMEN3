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

// Horarios definidos por doctor
$horariosPorDoctor = [
    'Dra. Mariana Torres'   => ['08:00', '08:30', '09:00', '09:30', '10:00'],
    'Dr. Luis Ramírez'      => ['10:00', '10:30', '11:00', '11:30'],
    'Dr. Javier Ortega'     => ['14:00', '14:30', '15:00'],
    'Dra. Carmen Lozano'    => ['13:00', '13:30', '14:00', '14:30'],
    'Dra. Paola Villanueva' => ['09:00', '09:30', '10:00'],
    'Dr. Miguel Herrera'    => ['08:00', '08:30', '11:00', '11:30'],
    'Dr. Andrés Gómez'      => ['15:00', '15:30', '16:00', '16:30'],
    'Dra. Elisa Domínguez'  => ['12:00', '12:30', '13:00', '13:30', '14:00']
];

// Validación
if ($fecha && $doctor && array_key_exists($doctor, $horariosPorDoctor)) {
    $horariosDisponibles = $horariosPorDoctor[$doctor];

    // Obtener horarios ocupados
    $stmt = $conexion->prepare("SELECT hora FROM cita WHERE fecha = ? AND doctor = ?");
    $stmt->bind_param("ss", $fecha, $doctor);
    $stmt->execute();
    $resultado = $stmt->get_result();

    $horariosOcupados = [];
    while ($row = $resultado->fetch_assoc()) {
        $horariosOcupados[] = substr($row['hora'], 0, 5); // HH:MM
    }
    $stmt->close();

    // Calcular los horarios aún disponibles
    $horariosFinales = array_values(array_diff($horariosDisponibles, $horariosOcupados));

    echo json_encode($horariosFinales);
} else {
    echo json_encode([]); // Parámetros faltantes o doctor no encontrado
}

$conexion->close();
?>
