<?php
session_start();
require '../db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM quejas WHERE id=?");
$stmt->execute([$id]);
$q = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("SELECT * FROM comentarios WHERE queja_id=? ORDER BY creado_at");
$stmt2->execute([$id]);
$coms = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<body>

<h2>Reporte #<?=$q['id']?></h2>

<p><b>Título:</b> <?=$q['titulo']?></p>
<p><b>Descripción:</b> <?=$q['descripcion']?></p>

<?php if($q['imagen']): ?>
<img src="../<?=$q['imagen']?>" width="300"><br>
<?php endif; ?>

<h3>Comentarios</h3>

<?php foreach($coms as $c): ?>
<p><?=$c['texto']?> <i>(<?=$c['creado_at']?>)</i></p>
<?php endforeach; ?>

</body>
</html>
