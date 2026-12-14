<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Contacto | Barbería Pro Max en 4K</title>
 <link rel="stylesheet" href="css/estilo.css">
 <script src="js/script.js" defer></script>
</head>
<body>
 <header>
   <h1>Barbería Pro Max en 4K</h1>
   <p>Ubícanos y resuelve tus dudas</p>
 </header>


 <nav class="menu">
   <a href="index.html">Inicio</a>
   <a href="servicios.html">Servicios</a>
   <a href="agendar.html">Agendar</a>
   <a href="citas.php">Citas</a>
   <a href="contacto.html" class="activo">Contacto</a>
 </nav>


 <main class="grid-dos">
   <section class="tarjeta">
     <h2>Información de la Sucursal</h2>
     <p><strong>Dirección:</strong> Av. Lázaro Cárdenas #404, Col. Centro, Pátzcuaro, Mich.</p>
     <p><strong>Horario:</strong> Lunes a Sábado de 10:00 AM a 8:00 PM.</p>
     <p><strong>Teléfono:</strong> (434) 555-0199</p>
     <p><strong>Instagram:</strong> @barberiapromax4k</p>
   </section>


   <section class="tarjeta">
     <h2>Envíanos un mensaje</h2>
     <form id="form-contacto" class="formulario">
       <label for="contacto-nombre">Tu nombre:</label>
       <input type="text" id="contacto-nombre" required>


       <label for="contacto-mensaje">Mensaje o duda:</label>
       <textarea id="contacto-mensaje" rows="4" required></textarea>


       <button type="submit" class="btn-primario">Enviar Mensaje</button>
       <p id="respuesta-contacto" class="alerta-exito"></p>
     </form>
   </section>
 </main>


 <footer>
   <p>Barbería Pro Max en 4K · CBTIS 94</p>
 </footer>
</body>
</html>


   $barbero_id = filter_var($_POST['barbero_id'] ?? 0, FILTER_VALIDATE_INT);
   $cliente = trim($_POST['cliente'] ?? '');
   $telefono = trim($_POST['telefono'] ?? '');
   $fecha = trim($_POST['fecha'] ?? '');
   $hora = trim($_POST['hora'] ?? '');
   $estado = trim($_POST['estado'] ?? 'Confirmada');


   if ($id && $barbero_id && $cliente !== '' && preg_match('/^[0-9]{10}$/', $telefono) && $fecha !== '' && $hora !== '') {
       $stmt = $conexion->prepare(
           'UPDATE citas SET barbero_id = ?, cliente = ?, telefono = ?, fecha = ?, hora = ?, estado = ? WHERE id = ?'
       );
       $stmt->bind_param('isssssi', $barbero_id, $cliente, $telefono, $fecha, $hora, $estado, $id);
       $stmt->execute();
       $stmt->close();
       $conexion->close();
       header('Location: citas.php?msg=actualizada');
       exit;
   }
}


// Si entran por GET, buscamos la cita a editar
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
if (!$id) {
   header('Location: citas.php');
   exit;
}


$stmt = $conexion->prepare('SELECT * FROM citas WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
$stmt->close();


$barberos = $conexion->query('SELECT id, nombre FROM barberos')->fetch_all(MYSQLI_ASSOC);
$conexion->close();


if (!$cita) {
   header('Location: citas.php');
   exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Editar Cita #<?= (int)$cita['id'] ?> | Barbería Pro Max en 4K</title>
 <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
 <header>
   <h1>Barbería Pro Max en 4K</h1>
   <p>Reprogramar o modificar cita</p>
 </header>


 <nav class="menu">
   <a href="index.html">Inicio</a>
   <a href="servicios.html">Servicios</a>
   <a href="agendar.html">Agendar</a>
   <a href="citas.php" class="activo">Citas</a>
   <a href="contacto.html">Contacto</a>
 </nav>


 <main>
   <section class="tarjeta formulario-contenedor">
     <h2>Editando Folio #<?= (int)$cita['id'] ?> (<?= htmlspecialchars($cita['servicio'], ENT_QUOTES, 'UTF-8') ?>)</h2>
     <form action="editar_cita.php" method="POST" class="formulario">
       <input type="hidden" name="id" value="<?= (int)$cita['id'] ?>">


       <label for="cliente">Nombre del cliente:</label>
       <input type="text" id="cliente" name="cliente" required maxlength="60" value="<?= htmlspecialchars($cita['cliente'], ENT_QUOTES, 'UTF-8') ?>">


       <label for="telefono">Teléfono (10 dígitos):</label>
       <input type="tel" id="telefono" name="telefono" required pattern="[0-9]{10}" value="<?= htmlspecialchars($cita['telefono'], ENT_QUOTES, 'UTF-8') ?>">


       <label for="barbero_id">Barbero asignado:</label>
       <select id="barbero_id" name="barbero_id" required>
         <?php foreach ($barberos as $b): ?>
           <option value="<?= (int)$b['id'] ?>" <?= $b['id'] == $cita['barbero_id'] ? 'selected' : '' ?>>
             <?= htmlspecialchars($b['nombre'], ENT_QUOTES, 'UTF-8') ?>
           </option>
         <?php endforeach; ?>
       </select>


       <label for="fecha">Fecha:</label>
       <input type="date" id="fecha" name="fecha" required value="<?= htmlspecialchars($cita['fecha'], ENT_QUOTES, 'UTF-8') ?>">


       <label for="hora">Horario:</label>
       <select id="hora" name="hora" required>
         <?php foreach (['10:00', '11:30', '13:00', '16:00', '17:30', '19:00'] as $h): ?>
           <option value="<?= $h ?>" <?= $cita['hora'] === $h ? 'selected' : '' ?>><?= $h ?></option>
         <?php endforeach; ?>
       </select>


       <label for="estado">Estado de la cita:</label>
       <select id="estado" name="estado" required>
         <option value="Confirmada" <?= $cita['estado'] === 'Confirmada' ? 'selected' : '' ?>>Confirmada</option>
         <option value="Completada" <?= $cita['estado'] === 'Completada' ? 'selected' : '' ?>>Completada</option>
         <option value="Reprogramada" <?= $cita['estado'] === 'Reprogramada' ? 'selected' : '' ?>>Reprogramada</option>
       </select>


       <div class="botones-form">
         <button type="submit" class="btn-primario">Guardar Cambios</button>
         <a href="citas.php" class="btn-secundario">Cancelar</a>
       </div>
     </form>
   </section>
 </main>


 <footer>
   <p>Barbería Pro Max en 4K · CBTIS 94</p>
 </footer>
</body>
</html>
