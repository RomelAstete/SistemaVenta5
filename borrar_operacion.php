<?php
include 'db.php';
$id = intval($_GET['id']);
$stmt = $conexion->prepare("DELETE FROM operaciones WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();
header('Location: listado.php');
exit();
