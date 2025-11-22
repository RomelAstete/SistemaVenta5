<?php
include 'db.php';
$res = $conexion->query("SELECT * FROM entidades ORDER BY tipo, nombre");
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Entidades</title>
</head>
<body class="container mt-4">
  <h4>Entidades (Clientes / Proveedores)</h4>
  <a href="dashboard.php" class="btn btn-link mb-2">Volver</a>
  <table class="table table-bordered">
    <tr><th>ID</th><th>Nombre</th><th>Tipo</th></tr>
    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo htmlspecialchars($r['nombre']); ?></td>
      <td><?php echo $r['tipo']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
