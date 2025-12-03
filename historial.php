<?php
session_start();
require '../db.php';

$id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM quejas WHERE usuario_id=? ORDER BY creado_at DESC");
$stmt->execute([$id]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<body>

<h2>Mi historial</h2>

<table border="1">
<tr><th>ID</th><th>Título</th><th>Estado</th><th>Acción</th></tr>

<?php foreach($rows as $r): ?>
<tr>
<td><?=$r['id']?></td>
<td><?=$r['titulo']?></td>
<td><?=$r['estado_id']?></td>
<td><a href="view_report.php?id=<?=$r['id']?>">Ver</a></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
