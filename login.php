<?php
session_start();
include 'db.php';
include 'functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    if (verify_password_and_migrate($conexion, $usuario, $password)) {
        $_SESSION['usuario'] = $usuario;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Login - Sistema Mejorado</title>
</head>
<body class="bg-light d-flex align-items-center" style="height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-5">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="card-title mb-3">Iniciar sesión</h4>
            <?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            <form method="post">
              <input class="form-control mb-2" name="usuario" placeholder="Usuario" required>
              <input class="form-control mb-2" name="password" type="password" placeholder="Contraseña" required>
              <button class="btn btn-primary w-100">Ingresar</button>
            </form>
            <p class="mt-2 text-muted small">Usuario por defecto: admin / Contraseña: admin123</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
