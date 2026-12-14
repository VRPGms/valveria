<?php
require_once __DIR__ . '/conexion.php';


$citas = [];
$errorDb = '';


try {
   $conexion = conectarBaseDatos();
   $sql = "SELECT c.id, c.cliente, c.telefono, c.servicio, c.precio, c.fecha, c.hora, c.estado, b.nombre AS barbero
           FROM citas c
           INNER JOIN barberos b ON c.barbero_id = b.id
           ORDER BY c.fecha ASC, c.hora ASC";
   $resultado = $conexion->query($sql);
   $citas = $resultado->fetch_all(MYSQLI_ASSOC);
   $conexion->close();
} catch (Throwable $e) {
   error_log($e->getMessage());
   $errorDb = 'No se pudieron cargar las citas de la base de datos.';
}


$msg = $_GET['msg'] ?? '';
$folio = (int)($_GET['folio'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Administrar Citas | Barbería Pro Max en 4K</title>
 <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
 <header>
   <h1>Barbería Pro Max en 4K</h1>
   <p>Panel de Administración de Citas (CRUD)</p>
 </header>


 <nav class="menu">
   <a href="index.html">Inicio</a>
   <a href="servicios.html">Servicios</a>
   <a href="agendar.html">Agendar</a>
   <a href="citas.php" class="activo">Citas</a>
   <a href="contacto.html">Contacto</a>
 </nav>


 <main>
   <section class="tarjeta">
     <div class="cabecera-tabla">
       <h2>Citas Registradas</h2>
       <a href="agendar.html" class="btn-primario">+ Nueva Cita</a>
     </div>


     <?php if ($msg === 'creada'): ?>
       <p class="alerta-exito">¡Cita agendada con éxito! Folio asignado: #<?= $folio ?></p>
     <?php elseif ($msg === 'actualizada'): ?>
       <p class="alerta-exito">La cita fue actualizada correctamente.</p>
     <?php elseif ($msg === 'eliminada'): ?>
       <p class="alerta-exito">La cita fue eliminada del sistema.</p>
     <?php endif; ?>


     <?php if ($errorDb !== ''): ?>
       <p class="alerta-error"><?= htmlspecialchars($errorDb, ENT_QUOTES, 'UTF-8') ?></p>
     <?php elseif (empty($citas)): ?>
       <p>No hay citas registradas por el momento.</p>
     <?php else: ?>
       <div class="tabla-responsiva">
         <table>
           <thead>
             <tr>
               <th>Folio</th>
               <th>Cliente</th>
               <th>Teléfono</th>
               <th>Barbero</th>
               <th>Servicio</th>
               <th>Total</th>
               <th>Fecha y Hora</th>
               <th>Estado</th>
               <th>Acciones</th>
             </tr>
           </thead>
           <tbody>
             <?php foreach ($citas as $cita): ?>
               <tr>
                 <td>#<?= (int)$cita['id'] ?></td>
                 <td><?= htmlspecialchars($cita['cliente'], ENT_QUOTES, 'UTF-8') ?></td>
                 <td><?= htmlspecialchars($cita['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                 <td><?= htmlspecialchars($cita['barbero'], ENT_QUOTES, 'UTF-8') ?></td>
                 <td><?= htmlspecialchars($cita['servicio'], ENT_QUOTES, 'UTF-8') ?></td>
                 <td>$<?= number_format((float)$cita['precio'], 2) ?></td>
                 <td><?= htmlspecialchars($cita['fecha'] . ' ' . $cita['hora'], ENT_QUOTES, 'UTF-8') ?></td>
                 <td><span class="badge"><?= htmlspecialchars($cita['estado'], ENT_QUOTES, 'UTF-8') ?></span></td>
                 <td class="acciones">
                   <a href="editar_cita.php?id=<?= (int)$cita['id'] ?>" class="btn-editar">Editar</a>
                   <form action="eliminar_cita.php" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar y eliminar esta cita?');">
                     <input type="hidden" name="id" value="<?= (int)$cita['id'] ?>">
                     <button type="submit" class="btn-eliminar">Eliminar</button>
                   </form>
                 </td>
               </tr>
             <?php endforeach; ?>
           </tbody>
         </table>
       </div>
     <?php endif; ?>
   </section>
 </main>


 <footer>
   <p>Barbería Pro Max en 4K · CBTIS 94</p>
 </footer>
</body>
</html>
 Conexion.php
<?php
function conectarBaseDatos(): mysqli
{
   mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
   $conexion = new mysqli('127.0.0.1', 'root', '', 'barberia_db', 3306);
   $conexion->set_charset('utf8mb4');
   return $conexion;
}
