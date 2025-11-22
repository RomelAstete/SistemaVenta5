<?php
include 'db.php';
$id = intval($_GET['id']);
$stmt = $conexion->prepare("SELECT id, entidad, monto, impuesto, fecha, tipo FROM operaciones WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    die('Operación no encontrada');
}
$row = $res->fetch_assoc();
$stmt->close();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Editar Operación</title>
</head>
<body class="container mt-4">
  <h4>Editar Operación #<?php echo $row['id']; ?></h4>
  <form action="actualizar_operacion.php" method="post">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <div class="mb-2"><input name="entidad" class="form-control" value="<?php echo htmlspecialchars($row['entidad']); ?>" required></div>
    <div class="mb-2"><input name="monto" type="number" step="0.01" class="form-control" value="<?php echo $row['monto']; ?>" required></div>
    <div class="mb-2"><input name="impuesto" type="number" step="0.01" class="form-control" value="<?php echo $row['impuesto']; ?>" required></div>
    <div class="mb-2"><input name="fecha" type="date" class="form-control" value="<?php echo $row['fecha']; ?>" required></div>
    <div class="mb-2">
      <select name="tipo" class="form-select" required>
        <option value="VENTA" <?php if($row['tipo']=='VENTA') echo 'selected'; ?>>VENTA</option>
        <option value="COMPRA" <?php if($row['tipo']=='COMPRA') echo 'selected'; ?>>COMPRA</option>
      </select>
    </div>
    <button class="btn btn-primary">Actualizar</button>
    <a href="listado.php" class="btn btn-link">Volver</a>
  </form>
</body>
</html>
