<?php
session_start();
require 'db.php';

$errors = [];

if($_POST){
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $pass = $_POST['password'];
    $conf = $_POST['confirm'];

    if($pass != $conf) {
        $errors[] = "Las contraseñas no coinciden.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo=?");
        $stmt->execute([$correo]);

        if($stmt->rowCount()>0){
            $errors[]="El correo ya está registrado.";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios(nombre,correo,password_hash,rol) VALUES(?,?,?,1)");
            $stmt->execute([$nombre,$correo,$hash]);
            header("Location: login.php");
            exit;
        }
    }
}
?>

<html>
<body>

<h2>Registro</h2>

<?php foreach($errors as $e) echo "<p>$e</p>"; ?>

<form method="post">
Nombre: <input type="text" name="nombre"><br>
Correo: <input type="email" name="correo"><br>
Contraseña: <input type="password" name="password"><br>
Confirmar: <input type="password" name="confirm"><br>
<input type="submit" value="Registrarse">
</form>

</body>
</html>
