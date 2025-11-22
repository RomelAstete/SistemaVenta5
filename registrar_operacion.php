<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';
$ents = $conexion->query("SELECT nombre,tipo FROM entidades ORDER BY nombre");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Registrar Operación</title>
</head>
<body class="container mt-4">
  <h4>Registrar Compra o Venta</h4>
  <form action="procesar_operacion.php" method="post">
    <div class="mb-2">
      <select name="entidad" class="form-select" required>
        <?php while($e = $ents->fetch_assoc()): ?>
          <option value="<?php echo htmlspecialchars($e['nombre']); ?>"><?php echo htmlspecialchars($e['nombre'] . ' (' . $e['tipo'] . ')'); ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="mb-2"><input name="monto" type="number" step="0.01" class="form-control" placeholder="Monto" required></div>
    <div class="mb-2"><input name="impuesto" type="number" step="0.01" class="form-control" placeholder="Impuesto" required></div>
    <div class="mb-2"><input name="fecha" type="date" class="form-control" required></div>
    <div class="mb-2">
      <select name="tipo" class="form-select" required>
        <option value="VENTA">VENTA</option>
        <option value="COMPRA">COMPRA</option>
      </select>
    </div>
    <button class="btn btn-success">Guardar</button>
    <a href="dashboard.php" class="btn btn-link">Volver</a>
  </form>
</body>
</html>
