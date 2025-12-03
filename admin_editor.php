<?php
session_start();
require '../db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM quejas WHERE id=?");
$stmt->execute([$id]);
$q = $stmt->fetch(PDO::FETCH_ASSOC);

if($_POST){
    if(isset($_POST['estado'])){
        $stmt = $pdo->prepare("UPDATE quejas SET estado_id=? WHERE id=?");
        $stmt->execute([$_POST['estado'], $id]);
    }

    if(isset($_POST['comentario'])){
        $stmt = $pdo->prepare("INSERT INTO comentarios(queja_id,usuario_id,texto) VALUES(?,?,?)");
        $stmt->execute([$id,$_SESSION['usuario_id'],$_POST['comentario']]);
    }

    header("Location: edit_report.php?id=".$id);
    exit;
}

$stmt2 = $pdo->prepare("SELECT * FROM comentarios WHERE queja_id=? ORDER BY creado_at");
$stmt2->execute([$id]);
$coms = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<body>

<h2>Editar reporte #<?=$q['id']?></h2>

<p><b>Título:</b> <?=$q['titulo']?></p>
<p><b>Descripción:</b> <?=$q['descripcion']?></p>

<form method="post">
Nuevo estado:
<select name="estado">
  <option value="1">Pendiente</option>
  <option value="2">En proceso</option>
  <option value="3">Resuelto</option>
</select>
<input type="submit" value="Cambiar estado">
</form>

<h3>Comentarios</h3>
<?php foreach($coms as $c): ?>
<p><?=$c['texto']?> (<?=$c['creado_at']?>)</p>
<?php endforeach; ?>

<form method="post">
Agregar comentario:<br>
<textarea name="comentario"></textarea><br>
<input type="submit" value="Agregar">
</form>

</body>
</html>
