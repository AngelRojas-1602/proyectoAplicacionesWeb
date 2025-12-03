<?php
session_start();
?>

<html>
<body>

<h1>Sistema de Quejas y Sugerencias</h1>

<?php if(isset($_SESSION['usuario_id'])): ?>
    <p>Bienvenido, <?=$_SESSION['nombre']?> | <a href="logout.php">Cerrar sesión</a></p>

    <?php if($_SESSION['rol'] == 1): ?>
        <a href="user/new_report.php">Enviar Queja </a><br>
        <a href="user/history.php">Mi Historial</a><br>
    <?php else: ?>
        <a href="admin/all_reports.php">Ver Reportes</a><br>
    <?php endif; ?>

<?php else: ?>
    <a href="login.php">Iniciar sesión</a><br>
    <a href="register.php">Registrarse</a><br>
<?php endif; ?>

</body>
</html>
