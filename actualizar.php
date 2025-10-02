<?php
require "conexion.php";
if($_POST){
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, apellido = ? WHERE id = ?");
    $stmt->execute([$nombre, $apellido, $id]);
    header("Location: index.php");
    exit;
}
?>