<?php
require "conexion.php";
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT id,nombre, apellido FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$usuario = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Document</title>
</head>
<body >
    <div class="h-[100vh] flex flex-col justify-center items-center">
        <h1 class="text-2xl font-bold mb-5">Formulario de edición</h1>
        <form class="bg-red-500/95 h-50 w-60 rounded-md flex justify-between items-center flex-col" action="actualizar.php" method="POST">
            <input  type="text" hidden name="id" value=<?= $usuario["id"] ?>>
            <input class="mt-3 bg-slate-600 rounded-sm h-8" type="text" name="nombre" value=<?= $usuario["nombre"] ?>>
            <input class="mt-3 bg-slate-600 rounded-sm h-8" type="text" name="apellido" value=<?= $usuario["apellido"] ?>>
            <button class="bg-indigo-400 my-5 w-[90%] rounded-sm" type="submit">Editar</button>
        </form>

    </div>
</body>
</html>