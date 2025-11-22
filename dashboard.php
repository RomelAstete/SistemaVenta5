<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';
$totalVentas = $conexion->query("SELECT COUNT(*) AS c, SUM(monto+impuesto) AS total FROM operaciones WHERE tipo='VENTA'")->fetch_assoc();
$totalCompras = $conexion->query("SELECT COUNT(*) AS c, SUM(monto+impuesto) AS total FROM operaciones WHERE tipo='COMPRA'")->fetch_assoc();
$saldo = $conexion->query("SELECT SUM(monto+impuesto) AS s FROM operaciones")->fetch_assoc();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Dashboard Mejorado</title>
</head>
<body class="container mt-4">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Panel - <?php echo htmlspecialchars($_SESSION['usuario']); ?></h3>
    <div>
      <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
  </div>

  <div class="row mt-4">
    <div class="col-md-3">
      <a href="registrar_operacion.php" class="btn btn-success w-100 mb-2">Registrar</a>
      <a href="listado.php?tipo=VENTA" class="btn btn-primary w-100 mb-2">Ventas</a>
      <a href="listado.php?tipo=COMPRA" class="btn btn-secondary w-100 mb-2">Compras</a>
      <a href="entidades.php" class="btn btn-outline-dark w-100 mb-2">Entidades</a>
      <a href="reportes.php" class="btn btn-outline-info w-100">Reportes</a>
    </div>
    <div class="col-md-9">
      <div class="row">
        <div class="col-md-4">
          <div class="card text-white bg-primary mb-3">
            <div class="card-body">
              <h5 class="card-title">Ventas</h5>
              <p class="card-text">Total ventas: <?php echo $totalVentas['c'] ?: 0; ?></p>
              <p class="card-text">Monto: S/. <?php echo number_format($totalVentas['total'] ?: 0,2); ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-white bg-secondary mb-3">
            <div class="card-body">
              <h5 class="card-title">Compras</h5>
              <p class="card-text">Total compras: <?php echo $totalCompras['c'] ?: 0; ?></p>
              <p class="card-text">Monto: S/. <?php echo number_format($totalCompras['total'] ?: 0,2); ?></p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-dark bg-light mb-3">
            <div class="card-body">
              <h5 class="card-title">Saldo total</h5>
              <p class="card-text">S/. <?php echo number_format($saldo['s'] ?: 0,2); ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="card p-3">
        <h5>Bienvenido al sistema mejorado</h5>
        <p>Usa el menú para registrar, editar o ver operaciones y reportes.</p>
      </div>
    </div>
  </div>
</body>
</html>
