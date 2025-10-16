<?php
require "conexion.php";
$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT id, nombre, apellido FROM usuarios WHERE id = ?");
$stmt->execute([$id]);

$usuario = $stmt->fetch();
?>
<?php include "header.php" ?>
<?php include "nav.php" ?>

<body >
    <div class="h-[100vh] flex flex-col justify-center items-center">
        <h1 class="text-2xl font-bold mb-5">Formulario de edición</h1>
        <form class="bg-red-300 h-80 w-80 rounded-md flex justify-between items-center flex-col" action="actualizar.php" method="POST">
            <input  type="text" hidden name="id" 
            value=<?= $usuario["id"] ?>
            >
            <label for="nombre">Nombre</label>
            <input class="mt-3 bg-slate-600 rounded-sm h-8" type="text" name="nombre" 
            value=<?= $usuario["nombre"] ?>
            >
            <label for="apellido">Apellido</label>
            <input class="mt-3 bg-slate-600 rounded-sm h-8" type="text" name="apellido" 
            value=<?= $usuario["apellido"] ?>
            >
            <button class="bg-indigo-400 my-5 w-[90%] rounded-sm" type="submit">Editar</button>
        </form>
    </div>
</body>
</html>