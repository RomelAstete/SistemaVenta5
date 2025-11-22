<?php
include 'db.php';

// 1) (monto + impuesto) > 500 and entidad Proveedor1 or Proveedor2
$q1 = $conexion->query("SELECT *,(monto+impuesto) AS total FROM operaciones WHERE (monto+impuesto) > 500 AND (entidad='Proveedor1' OR entidad='Proveedor2')");

// 2) Compras BETWEEN fechas (example 2025-11-01 to 2025-11-30)
$q2 = $conexion->query("SELECT *,(monto+impuesto) AS total FROM operaciones WHERE tipo='COMPRA' AND fecha BETWEEN '2025-11-01' AND '2025-11-30'");

// 3) Ventas donde monto <100 or monto >700 pero NO sean del cliente 'Luis'
$q3 = $conexion->query("SELECT *,(monto+impuesto) AS total FROM operaciones WHERE (monto < 100 OR monto > 700) AND entidad != 'Luis' AND tipo='VENTA'");

// 4) Mostrar total ordenado desc
$q4 = $conexion->query("SELECT entidad,monto,impuesto,(monto+impuesto) AS total FROM operaciones ORDER BY total DESC");

// 5) Consulta mala y corregida (show both)
$q5_bad = $conexion->query("SELECT * FROM operaciones WHERE entidad='Proveedor1' OR entidad='Proveedor2' AND monto > 300");
$q5_good = $conexion->query("SELECT * FROM operaciones WHERE (entidad='Proveedor1' OR entidad='Proveedor2') AND monto > 300");

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Reportes Mejorados</title>
</head>
<body class="container mt-4">
  <h4>Reportes (Tarea Final)</h4>
  <a href="dashboard.php" class="btn btn-link mb-2">Volver</a>

  <h5>1) Operaciones con total > 500 y entidad Proveedor1 o Proveedor2</h5>
  <table class="table table-sm table-bordered">
    <tr><th>ID</th><th>Entidad</th><th>Total</th><th>Tipo</th><th>Fecha</th></tr>
    <?php while($r = $q1->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo htmlspecialchars($r['entidad']); ?></td>
      <td><?php echo $r['total']; ?></td>
      <td><?php echo $r['tipo']; ?></td>
      <td><?php echo $r['fecha']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h5>2) Compras en noviembre 2025 (BETWEEN)</h5>
  <table class="table table-sm table-bordered">
    <tr><th>ID</th><th>Entidad</th><th>Total</th><th>Fecha</th></tr>
    <?php while($r = $q2->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo htmlspecialchars($r['entidad']); ?></td>
      <td><?php echo $r['total']; ?></td>
      <td><?php echo $r['fecha']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h5>3) Ventas monto <100 o >700 y no sean 'Luis'</h5>
  <table class="table table-sm table-bordered">
    <tr><th>ID</th><th>Entidad</th><th>Monto</th><th>Total</th><th>Fecha</th></tr>
    <?php while($r = $q3->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo htmlspecialchars($r['entidad']); ?></td>
      <td><?php echo $r['monto']; ?></td>
      <td><?php echo $r['total']; ?></td>
      <td><?php echo $r['fecha']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h5>4) Total (monto+impuesto) ordenado de mayor a menor</h5>
  <table class="table table-sm table-bordered">
    <tr><th>Entidad</th><th>Monto</th><th>Impuesto</th><th>Total</th></tr>
    <?php while($r = $q4->fetch_assoc()): ?>
    <tr>
      <td><?php echo htmlspecialchars($r['entidad']); ?></td>
      <td><?php echo $r['monto']; ?></td>
      <td><?php echo $r['impuesto']; ?></td>
      <td><?php echo $r['total']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <h5>5) Consulta con mala precedencia (resultado) vs corrección</h5>
  <p>Mala precedencia (ejecutada sin paréntesis):</p>
  <table class="table table-sm table-bordered">
    <tr><th>ID</th><th>Entidad</th><th>Monto</th><th>Total</th></tr>
    <?php while($r = $q5_bad->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo htmlspecialchars($r['entidad']); ?></td>
      <td><?php echo $r['monto']; ?></td>
      <td><?php echo $r['monto'] + $r['impuesto']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

  <p>Consulta corregida (con paréntesis):</p>
  <table class="table table-sm table-bordered">
    <tr><th>ID</th><th>Entidad</th><th>Monto</th><th>Total</th></tr>
    <?php while($r = $q5_good->fetch_assoc()): ?>
    <tr>
      <td><?php echo $r['id']; ?></td>
      <td><?php echo htmlspecialchars($r['entidad']); ?></td>
      <td><?php echo $r['monto']; ?></td>
      <td><?php echo $r['monto'] + $r['impuesto']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>

</body>
</html>
