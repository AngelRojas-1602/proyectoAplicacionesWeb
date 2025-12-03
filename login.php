<?php
session_start();
require 'db.php';

$error = "";

if($_POST){
    $correo = $_POST['correo'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo=?");
    $stmt->execute([$correo]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if($u && password_verify($pass, $u['password_hash'])){
        $_SESSION['usuario_id']=$u['id'];
        $_SESSION['nombre']=$u['nombre'];
        $_SESSION['rol']=$u['rol'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Datos incorrectos";
    }
}
?>

<html>
<body>

<h2>Iniciar sesión</h2>

<p><?=$error?></p>

<form method="post">
Correo: <input type="email" name="correo"><br>
Contraseña: <input type="password" name="password"><br>
<input type="submit" value="Entrar">
</form>

<a href="recover.php">¿Olvidaste tu contraseña?</a>

</body>
</html>
