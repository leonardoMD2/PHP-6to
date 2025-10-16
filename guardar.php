<?php
require "conexion.php";
$stmt = $pdo->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll();
?>

<?php include "header.php" ?>
<?php include "nav.php" ?>
<main class="h-screen flex items-center justify-center flex-col">
<h1>Guardar usuario</h1>
    <form class="bg-red-500/95 h-50 w-60 rounded-md flex justify-between items-center flex-col" action="crear.php" method="POST">
        <label for="nombre">Nombre</label>
        <input class="mt-3 bg-slate-600 rounded-sm h-8" type="text" name="nombre" >
        <label for="apellido">Apellido</label>
        <input class="mt-3 bg-slate-600 rounded-sm h-8" type="text" name="apellido" >
        <button class="bg-indigo-400 my-5 w-[90%] rounded-sm" type="submit">Guardar</button>
    </form>
</main>