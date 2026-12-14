<?php
require_once __DIR__ . '/conexion.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
   header('Location: agendar.html');
   exit;
}


$cliente = trim($_POST['cliente'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$barbero_id = filter_var($_POST['barbero_id'] ?? 0, FILTER_VALIDATE_INT);
$servicio = trim($_POST['servicio'] ?? '');
$precio = filter_var($_POST['precio'] ?? 0, FILTER_VALIDATE_FLOAT);
$fecha = trim($_POST['fecha'] ?? '');
$hora = trim($_POST['hora'] ?? '');


$horariosValidos = ['10:00', '11:30', '13:00', '16:00', '17:30', '19:00'];


if (
   $cliente === '' || strlen($cliente) > 60 ||
   !preg_match('/^[0-9]{10}$/', $telefono) ||
   !$barbero_id || $barbero_id < 1 ||
   $servicio === '' || $precio === false || $precio <= 0 ||
   $fecha === '' || !in_array($hora, $horariosValidos, true)
) {
   header('Location: agendar.html?error=datos_invalidos');
   exit;
}


try {
   $conexion = conectarBaseDatos();
   $stmt = $conexion->prepare(
       'INSERT INTO citas (barbero_id, cliente, telefono, servicio, precio, fecha, hora) VALUES (?, ?, ?, ?, ?, ?, ?)'
   );
   $stmt->bind_param('isssdss', $barbero_id, $cliente, $telefono, $servicio, $precio, $fecha, $hora);
   $stmt->execute();
   $folio = $conexion->insert_id;
   $stmt->close();
   $conexion->close();


   header("Location: citas.php?msg=creada&folio=$folio");
   exit;
} catch (Throwable $e) {
   error_log($e->getMessage());
   header('Location: agendar.html?error=servidor');
   exit;
}
