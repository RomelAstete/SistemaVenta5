<?php
include 'db.php';
$id = intval($_POST['id']);
$entidad = $_POST['entidad'];
$monto = floatval($_POST['monto']);
$impuesto = floatval($_POST['impuesto']);
$fecha = $_POST['fecha'];
$tipo = $_POST['tipo'];

$stmt = $conexion->prepare("UPDATE operaciones SET entidad=?, monto=?, impuesto=?, fecha=?, tipo=? WHERE id = ?");
$stmt->bind_param('sddssi', $entidad, $monto, $impuesto, $fecha, $tipo, $id);
$stmt->execute();
$stmt->close();

// update entidades table if needed
$chk = $conexion->prepare("SELECT id FROM entidades WHERE nombre = ?");
$chk->bind_param('s', $entidad);
$chk->execute();
$chk->store_result();
if ($chk->num_rows == 0) {
    $tipo_ent = (stripos($entidad, 'proveedor') !== false) ? 'PROVEEDOR' : 'CLIENTE';
    $ins = $conexion->prepare("INSERT INTO entidades (nombre,tipo) VALUES (?,?)");
    $ins->bind_param('ss', $entidad, $tipo_ent);
    $ins->execute();
    $ins->close();
}
$chk->close();

header('Location: listado.php');
exit();
