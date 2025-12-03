<?php
require 'db.php';

$msg = "";

if($_POST){
    $correo = $_POST['correo'];

    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo=?");
    $stmt->execute([$correo]);
    $u = $stmt->fetch();

    if($u){
        $temp = "Temp1234";
        $hash = password_hash($temp, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE usuarios SET password_hash=? WHERE id=?");
        $stmt->execute([$hash,$u['id']]);

        $msg="Contraseña temporal generada: $temp";
    } else {
        $msg="Correo no encontrado.";
    }
}
?>

<html>
<body>

<h2>Recuperar contraseña</h2>

<p><?=$msg?></p>

<form method="post">
Correo: <input type="email" name="correo"><br>
<input type="submit" value="Enviar">
</form>

</body>
</html>
