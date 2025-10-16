<?php
require "conexion.php";
$stmt = $pdo->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll();
?>

<?php include "header.php" ?>
<body>
    <h1 class="text-center text-4xl font-bold">CRUD PHP + MySQL</h1>
    <header class="flex items-center w-full justify-between px-2">
        <h3 class="text-center text-xl font-bold">Lista de usuarios</h3>
        <div class="flex items-center justify-center h-10 w-10 bg-green-700 rounded-full  hover:bg-green-800 active:opacity-90">
            <a class="text-white font-bold  text-center" href="guardar.php">+</a>
        </div>
    </header>
    <section class="mx-5 grid grid-cols-3 gap-3 h-[90dvh] items-center  ">
        <?php foreach($usuarios as $usuario): ?>
            <article class="flex items-center justify-around flex-col bg-red-300 rounded-md h-5/6  drop-shadow-xl/30">
                <p class="font-bold text-xl">
                    <span>Nombre:</span>
                    <?= $usuario["nombre"] ?> 
                </p>
                <p class="font-bold text-xl">
                    <span>Apellido:</span>
                    <?= $usuario["apellido"] ?> 
                </p>
                <div class="my-3 mx-auto flex justify-center gap-4">
                    <a class="bg-blue-950  text-white font-thin p-3 rounded-sm hover:bg-blue-800 active:opacity-90" href="editar.php?id=<?= $usuario["id"] ?>">Editar</a>
                    <a class="bg-red-950 text-white font-thin p-3 rounded-sm hover:bg-red-800 active:opacity-90" href="eliminar.php?id=<?= $usuario["id"] ?>">Eliminar</a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
</body>
</html>