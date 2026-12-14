<?php
require_once __DIR__ . '/conexion.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
   if ($id && $id > 0) {
       try {
           $conexion = conectarBaseDatos();
           $stmt = $conexion->prepare('DELETE FROM citas WHERE id = ?');
           $stmt->bind_param('i', $id);
           $stmt->execute();
           $stmt->close();
           $conexion->close();
           header('Location: citas.php?msg=eliminada');
           exit;
       } catch (Throwable $e) {
           error_log($e->getMessage());
       }
   }
}


header('Location: citas.php');
exit;
