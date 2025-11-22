<?php
function verify_password_and_migrate($conexion, $usuario, $password_plain) {
    // Get stored password
    $stmt = $conexion->prepare("SELECT id,password FROM usuarios WHERE usuario = ?");
    $stmt->bind_param('s', $usuario);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) { $stmt->close(); return false; }
    $row = $res->fetch_assoc();
    $stored = $row['password'];
    $id = $row['id'];
    $stmt->close();

    // If stored looks like a php password_hash (starts with $2y$ or $argon), use password_verify
    if (strpos($stored, '$2y$') === 0 || strpos($stored, '$argon') === 0 || strlen($stored) > 60) {
        if (password_verify($password_plain, $stored)) return true;
        return false;
    } else {
        // legacy md5
        if (md5($password_plain) === $stored) {
            // migrate: hash with password_hash and update
            $newhash = password_hash($password_plain, PASSWORD_DEFAULT);
            $upd = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $upd->bind_param('si', $newhash, $id);
            $upd->execute();
            $upd->close();
            return true;
        } else {
            return false;
        }
    }
}
?>
