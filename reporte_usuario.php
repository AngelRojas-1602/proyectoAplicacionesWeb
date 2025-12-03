<?php
session_start();
require '../db.php';

if($_SESSION['rol'] != 1){
    header("Location: ../index.php");
    exit;
}

$mensaje = "";

if($_POST){
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    $img = NULL;
    if($_FILES['imagen']['error'] == 0){
        $nombre = uniqid().$_FILES['imagen']['name'];
        move_uploaded_file($_FILES['imagen']['tmp_name'], "../uploads/".$nombre);
        $img = "uploads/".$nombre;
    }

    $stmt = $pdo->prepare("INSERT INTO quejas(usuario_id,titulo,descripcion,imagen) VALUES(?,?,?,?)");
    $stmt->execute([$_SESSION['usuario_id'],$titulo,$descripcion,$img]);

    $mensaje = "Queja enviada correctamente";
}
?>

<html>
<body>

<h2>Nueva queja</h2>

<p><?=$mensaje?></p>

<form method="post" enctype="multipart/form-data">
Título: <input type="text" name="titulo"><br>
Descripción: <br>
<textarea name="descripcion"></textarea><br>
Imagen: <input type="file" name="imagen"><br>
<input type="submit" value="Enviar">
</form>

</body>
</html>
