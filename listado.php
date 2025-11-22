<?php
include 'db.php';
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
if ($tipo == 'VENTA' || $tipo == 'COMPRA') {
    $stmt = $conexion->prepare("SELECT id, entidad, monto, impuesto, fecha, tipo, (monto+impuesto) AS total FROM operaciones WHERE tipo = ? ORDER BY fecha DESC");
    $stmt->bind_param('s', $tipo);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conexion->query("SELECT id, entidad, monto, impuesto, fecha, tipo, (monto+impuesto) AS total FROM operaciones ORDER BY fecha DESC");
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Listado</title>
</head>
<body class="container mt-4">
  <h4>Listado de <?php echo $tipo ? $tipo : 'Operaciones'; ?></h4>
  <a href="dashboard.php" class="btn btn-link mb-2">Volver</a>
  <table class="table table-bordered">
    <tr><th>ID</th><th>Entidad</th><th>Monto</th><th>Impuesto</th><th>Total</th><th>Fecha</th><th>Tipo</th><th>Acciones</th></tr>
    <?php while ($f = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $f['id']; ?></td>
      <td><?php echo htmlspecialchars($f['entidad']); ?></td>
      <td><?php echo $f['monto']; ?></td>
      <td><?php echo $f['impuesto']; ?></td>
      <td><?php echo $f['total']; ?></td>
      <td><?php echo $f['fecha']; ?></td>
      <td><?php echo $f['tipo']; ?></td>
      <td>
        <a href="editar_operacion.php?id=<?php echo $f['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
        <a href="borrar_operacion.php?id=<?php echo $f['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar operación?');">Borrar</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
