<?php
require "conexion.php";
$stmt = $pdo->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD PHP + MySQL</title>
</head>
<body>
    <h1>CRUD PHP + MySQL</h1>
    
    <h3>Lista de usuarios</h3>
    <?php foreach($usuarios as $usuario): ?>
        <p>
            <?= $usuario["nombre"] ?> <?= $usuario["apellido"] ?>
            <a href="editar.php?id=<?= $usuario["id"] ?>">Editar</a>
        </p>
    <?php endforeach; ?>
</body>
</html>