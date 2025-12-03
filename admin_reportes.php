<?php
session_start();
require '../db.php';

if($_SESSION['rol'] != 0){
    header("Location: ../index.php");
    exit;
}

$rows = $pdo->query("SELECT * FROM quejas ORDER BY creado_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
<body>

<h2>Todos los reportes</h2>

<table border="1">
<tr><th>ID</th><th>Título</th><th>Usuario</th><th>Estado</th><th>Acción</th></tr>

<?php foreach($rows as $r): ?>
<tr>
<td><?=$r['id']?></td>
<td><?=$r['titulo']?></td>
<td><?=$r['usuario_id']?></td>
<td><?=$r['estado_id']?></td>
<td><a href="edit_report.php?id=<?=$r['id']?>">Editar</a></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
