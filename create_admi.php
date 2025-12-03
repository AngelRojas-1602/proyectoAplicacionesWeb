<?php
require 'db.php';
$hash = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO usuarios(nombre,correo,password_hash,rol) VALUES(?,?,?,0)");
$stmt->execute(["Admin","admin@mail.com",$hash]);
echo "Administrador creado";
