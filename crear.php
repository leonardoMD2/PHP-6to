<?php
require "conexion.php";
if($_POST){
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, apellido) VALUES (?,?)");
    $stmt->execute([$nombre, $apellido]);
    header("Location: index.php");
    exit;
}
?>